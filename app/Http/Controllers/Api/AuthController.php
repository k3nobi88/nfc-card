<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Auth\Events\Registered;
use App\Models\Account;
use Illuminate\Support\Facades\DB;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        // Validate registration details
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);


// Create user and personal workspace together.
$user = DB::transaction(function () use ($validated) {
    $user = User::create([
        'name' => $validated['name'],
        'email' => strtolower($validated['email']),
        'password' => Hash::make($validated['password']),
    ]);

    $workspace = Account::create([
        'name' => $user->name . "'s Workspace",
        'type' => 'personal',
        'status' => 'active',
    ]);

    $user->accounts()->attach($workspace->id, [
        'role' => 'owner',
    ]);

    return $user;
});

// Notify user only after successful database transaction.
event(new Registered($user));
        // Generate Sanctum API token
        $token = $user->createToken('nfc-api')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'User registered successfully.',
            'data' => [
                'user' => $user,
                'token' => $token,
            ],
        ], 201);
    }


public function login(Request $request)
{
    // Validate login details
    $validated = $request->validate([
        'email' => 'required|email',
        'password' => 'required|string',
    ]);

    // Find user by email
    $user = User::where(
        'email',
        strtolower($validated['email'])
    )->first();

    // Check credentials
    if (!$user || !Hash::check($validated['password'], $user->password)) {
        return response()->json([
            'success' => false,
            'message' => 'Invalid email or password.',
        ], 401);
    }

    // Generate authentication token
    $token = $user->createToken('nfc-api')->plainTextToken;

    return response()->json([
        'success' => true,
        'message' => 'Login successful.',
        'data' => [
            'user' => $user,
            'token' => $token,
        ],
    ]);
}


    public function logout(Request $request)
    {
        // Revoke the token that was used to authenticate the current request
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
        ]);
    }
}
