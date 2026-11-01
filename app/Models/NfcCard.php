<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class NfcCard extends Model
{
    use HasFactory;

    protected $fillable = [
        'digital_card_id',
        'label',
        'is_active',
    ];

protected $hidden = [
    'activation_code_hash',
];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (NfcCard $card) {
            // Generate a unique random token automatically
            $card->token = Str::random(48);
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function digitalCard(): BelongsTo
    {
        return $this->belongsTo(DigitalCard::class);
    }
}
