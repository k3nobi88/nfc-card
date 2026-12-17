<?php

namespace App\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::super-admin')]
abstract class SuperAdminPage extends Component
{
    public function boot(): void
    {
        $user = auth()->user();

        abort_unless($user?->is_super_admin === true && $user->hasVerifiedEmail(), 403);
    }
}
