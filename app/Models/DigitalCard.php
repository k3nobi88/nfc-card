<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class DigitalCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'account_id',
        'slug',
        'display_name',
        'job_title',
        'company',
        'bio',
        'contact_email',
        'phone',
        'website',
        'profile_photo',
        'location',
        'theme',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

public function account(): BelongsTo
{
    return $this->belongsTo(Account::class);
}


    public function socialLinks(): HasMany
    {
        return $this->hasMany(SocialLink::class)->orderBy('sort_order');
    }

    public function customLinks(): HasMany
    {
        return $this->hasMany(CustomLink::class)->orderBy('sort_order');
    }

    public function nfcCards(): HasMany
    {
        return $this->hasMany(NfcCard::class);
    }

public function scopePubliclyAccessible(Builder $query): Builder
{
    return $query
        ->where('is_active', true)
        ->where(function (Builder $query) {
            $query->whereNull('account_id')
                ->orWhereHas('account', function (Builder $account) {
                    $account->where('status', 'active');
                });
        })
        ->whereHas('nfcCards', function (Builder $nfcQuery) {
            $nfcQuery
                ->where('is_active', true)
                ->whereNotNull('user_id')
                ->whereNotNull('claimed_at')
                ->where(function (Builder $workspaceQuery) {
                    $workspaceQuery
                        ->whereColumn(
                            'nfc_cards.account_id',
                            'digital_cards.account_id'
                        )
                        ->orWhere(function (Builder $legacyQuery) {
                            $legacyQuery
                                ->whereNull('nfc_cards.account_id')
                                ->whereNull('digital_cards.account_id');
                        });
                });
        });
}

}
