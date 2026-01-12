<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;

class AuthController extends BaseApiController
{
    /**
     * Register user (API token based).
     * Default role: Eleve
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'sometimes|string|in:Administrateur,Directeur,Secretaire,Professeur,Eleve,Parent',
        ]);

        $roleName = $validated['role'] ?? 'Eleve';

        // Ensure roles exist with correct case
        Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        $user->assignRole($roleName);

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->sendResponse([
            'user' => $user->load('roles'),
            'token' => $token,
        ], 'Inscription réussie', 201);
    }

    /**
     * Login user
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Les identifiants sont incorrects.'],
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return $this->sendResponse([
            'user' => $user->load('roles'),
            'token' => $token,
        ], 'Connexion réussie');
    }

    /**
     * Get current user
     */
    public function me(Request $request)
    {
        $user = $request->user()->load('roles');
        return $this->sendResponse($user);
    }

    /**
     * Logout user
     */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return $this->sendResponse(null, 'Déconnexion réussie');
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return $this->sendError('Le mot de passe actuel est incorrect', null, 400);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        return $this->sendResponse(null, 'Mot de passe mis à jour avec succès');
    }
}
