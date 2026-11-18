<?php

use App\Models\NfcCard;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use App\Services\NfcCardProvisioningService;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Url;
use App\Mail\NfcActivationInvitationMail;
use App\Services\NfcActivationInvitationService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;

new #[Layout('layouts::super-admin')] class extends Component
{
    use WithPagination;

    public string $search = '';

    #[Url(as: 'status')]
public string $status = 'all';

    public string $newCardLabel = '';
    public string $invitationEmail = '';

#[Locked]
public ?string $lastActivationCode = null;

#[Locked]
public ?string $lastNfcPath = null;

#[Locked]
public ?int $lastCardId = null;

    public function boot(): void
    {
        abort_unless(
            auth()->user()?->is_super_admin === true,
            403
        );
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
    }

    #[Computed]
    public function stats(): array
    {
        return [
            'total' => NfcCard::count(),

            'claimed' => NfcCard::whereNotNull('claimed_at')
                ->count(),

            'unclaimed' => NfcCard::whereNull('claimed_at')
                ->count(),

            'active' => NfcCard::where('is_active', true)
                ->count(),

            'inactive' => NfcCard::where('is_active', false)
                ->count(),
        ];
    }

    #[Computed]
    public function cards(): LengthAwarePaginator
    {
        $query = NfcCard::query()
            ->with([
                'user:id,name,email',
                'digitalCard:id,display_name',
            ]);

        $search = trim($this->search);

        if ($search !== '') {
            $query->where(function (Builder $q) use ($search) {
                $q->where('label', 'like', "%{$search}%");

                if (ctype_digit($search)) {
                    $q->orWhere('id', (int) $search);
                }

                $q->orWhereHas('user', function (Builder $userQuery) use ($search) {
                    $userQuery
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        switch ($this->status) {
            case 'claimed':
                $query->whereNotNull('claimed_at');
                break;

            case 'unclaimed':
                $query->whereNull('claimed_at');
                break;

            case 'active':
                $query->where('is_active', true);
                break;

            case 'inactive':
                $query->where('is_active', false);
                break;
        }

        return $query
            ->orderByDesc('id')
            ->paginate(15);
    }

public function provisionCard(
    NfcCardProvisioningService $service
): void {
    abort_unless(
        auth()->user()?->is_super_admin === true,
        403
    );

    $this->newCardLabel = trim($this->newCardLabel);

    $this->validate([
        'newCardLabel' => ['nullable', 'string', 'max:100'],
    ]);

    $result = $service->provision(
        $this->newCardLabel ?: null
    );

    $card = $result['card'];

    $this->lastCardId = $card->id;

    $this->lastNfcPath = route(
        'nfc.redirect',
        ['token' => $card->token],
        false
    );

    $this->lastActivationCode = $result['activation_code'];

    $this->newCardLabel = '';

    // Refresh inventory after provisioning.
    unset($this->stats, $this->cards);
}

public function dismissProvisionResult(): void
{
    $this->lastActivationCode = null;
    $this->lastNfcPath = null;
    $this->lastCardId = null;
}

#[Url(as: 'card')]
public ?int $selectedCardId = null;

#[Computed]
public function selectedCard(): ?NfcCard
{
    if ($this->selectedCardId === null) {
        return null;
    }

    return NfcCard::query()
        ->with([
            'user:id,name,email',
            'digitalCard:id,display_name',
        ])
        ->find($this->selectedCardId);
}

public function openCard(int $cardId): void
{
    $card = NfcCard::findOrFail($cardId);

    $this->selectedCardId = $card->id;
}

public function closeCard(): void
{
    $this->selectedCardId = null;
}


public function sendActivationInvitation(
    NfcActivationInvitationService $service
): void {
    abort_unless(
        auth()->user()?->is_super_admin === true,
        403
    );

    $this->validate([
        'invitationEmail' => ['required', 'email', 'max:255'],
    ]);

    $card = NfcCard::findOrFail($this->selectedCardId);

    try {
        DB::transaction(function () use ($service, $card) {
            // Generate or replace the activation invitation.
            $result = $service->create(
                $card,
                $this->invitationEmail
            );

            $invitation = $result['invitation'];

            $activationUrl = route(
                'nfc.invitation.show',
                ['token' => $result['token']]
            );

            // A sending exception will roll back
            // the invitation database changes.
            Mail::to($invitation->recipient_email)->send(
                new NfcActivationInvitationMail(
                    $activationUrl,
                    $card->label ?: 'NFC Card #'.$card->id
                )
            );

            $invitation->update([
                'sent_at' => now(),
            ]);
        });

    } catch (ValidationException $e) {
        $message = collect($e->errors())
            ->flatten()
            ->first() ?? 'Unable to create invitation.';

        $this->addError('invitationEmail', $message);

        return;

    } catch (\Throwable $e) {
        report($e);

        $this->addError(
            'invitationEmail',
            'Unable to send activation email. The previous invitation was preserved.'
        );

        return;
    }

    $this->reset('invitationEmail');

    $message = config('mail.default') === 'log'
        ? 'Activation email saved to Laravel log (local testing).'
        : 'Activation email submitted successfully.';

    $this->dispatch(
        'toast',
        type: 'success',
        message: $message
    );
}


public function clearFilters(): void
{
    $this->search = '';
    $this->status = 'all';

    $this->resetPage();
}

};
