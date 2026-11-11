<?php

use App\Models\Account;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Component;
use Illuminate\Auth\Events\Registered;

new class extends Component
{
    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';

    public function register()
    {
        // Limit repeated registration attempts from the same IP address.
        $key = 'web-registration:' . request()->ip();

        if (RateLimiter::tooManyAttempts($key, 10)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'email' => "Too many registration attempts. Try again in {$seconds} seconds.",
            ]);
        }

        RateLimiter::hit($key, 600);

        // Normalize fields before checking uniqueness.
        $this->name = trim($this->name);
        $this->email = Str::lower(trim($this->email));

        $validated = $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)->mixedCase()->numbers()],
            'password_confirmation' => ['required', 'same:password'],
        ]);

        // Keep the user, workspace, and membership atomic.
        [$user, $workspace] = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
// Send verification notification after successful registration.
event(new Registered($user));
            $workspace = Account::create([
                'name' => $user->name . "'s Workspace",
                'type' => 'personal',
                'status' => 'active',
            ]);

            $user->accounts()->attach($workspace->id, ['role' => 'owner']);

            return [$user, $workspace];
        });

        // Public registration never grants a system-level admin role.

Auth::login($user);
session()->regenerate();
session()->put('active_account_id', $workspace->id);


        return $this->redirect(route('verification.notice'));
    }
};
