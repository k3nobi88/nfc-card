<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $fillable = [
        'name',
        'type',
        'status',
    ];

    // Users belonging to this account
    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'account_user')
            ->withPivot('role')
            ->withTimestamps();
    }

    // Digital cards belonging to this account
    public function digitalCards(): HasMany
    {
        return $this->hasMany(DigitalCard::class);
    }

    public function teamInvitations(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
    return $this->hasMany(TeamInvitation::class);
    }

}
