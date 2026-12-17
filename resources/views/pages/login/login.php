<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use App\Models\NfcCard;

new class extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $validated = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ]);

        $key = Str::lower($validated['email'])
            . '|' . request()->ip();

        // Prevent unlimited login attempts
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Too many login attempts. Try again in {$seconds} seconds.",
            ]);
        }

        // Authenticate using Laravel's web session
        if (! Auth::attempt(
            [
                'email' => $validated['email'],
                'password' => $validated['password'],
            ],
            $validated['remember']
        )) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages([
                'email' => 'Invalid email or password.',
            ]);
        }

        RateLimiter::clear($key);

        // Protect against session fixation
        session()->regenerate();

// Redirect Super Admin directly to Platform Console.
if (Auth::user()->is_super_admin === true) {
    session()->forget('active_account_id');

    return $this->redirect(
        route('super-admin.dashboard'),
        navigate: false
    );
}

        // Get all active accounts belonging to this user
        $accounts = Auth::user()
            ->accounts()
            ->where('status', 'active')
            ->get();

        // Clear previous workspace selection
        session()->forget('active_account_id');

        // If user has exactly one account, enter it automatically
        if ($accounts->count() === 1) {
            $account = $accounts->first();

            session()->put(
                'active_account_id',
                $account->id
            );

            // Return to NFC activation after login,
            // but only for a valid unclaimed card.
            $pendingNfcToken = session()->get('pending_nfc_activation_token');

            if (is_string($pendingNfcToken)) {
                $canActivate = NfcCard::query()
                    ->where('token', $pendingNfcToken)
                    ->whereNull('user_id')
                    ->whereNull('claimed_at')
                    ->where('is_active', false)
                    ->whereNotNull('activation_code_hash')
                    ->exists();

                session()->forget(
                    'pending_nfc_activation_token'
                );

                if ($canActivate) {
                    return $this->redirect(
                        route('nfc.activate', [
                            'token' => $pendingNfcToken,
                        ]),
                        navigate: false
                    );
                }
            }


if ($account->type === 'business') {
    return $this->redirectIntended(
        default: route('dashboard.business'),
        navigate: false
    );
}

return $this->redirectIntended(
    default: route('dashboard'),
    navigate: false
);

        }

        // Multiple accounts: let user choose.
        // No active accounts: show the no-access message.
        return $this->redirect(
            route('dashboard.select-workspace'),
            navigate: true
        );

;
    }
};
