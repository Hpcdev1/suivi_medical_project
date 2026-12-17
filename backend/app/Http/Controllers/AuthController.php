<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /** Inscription d'un patient : son carnet en ligne est créé immédiatement. */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:30',
            'date_naissance' => 'nullable|date|before:today',
            'sexe' => 'nullable|in:M,F',
            'groupe_sanguin' => 'nullable|string|max:3',
            'adresse' => 'nullable|string|max:255',
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'phone' => $data['phone'] ?? null,
                'role' => 'patient',
            ]);

            Patient::create([
                'user_id' => $user->id,
                'numero_carnet' => Patient::genererNumeroCarnet(),
                'date_naissance' => $data['date_naissance'] ?? null,
                'sexe' => $data['sexe'] ?? null,
                'groupe_sanguin' => $data['groupe_sanguin'] ?? null,
                'adresse' => $data['adresse'] ?? null,
            ]);

            return $user;
        });

        return response()->json([
            'token' => $user->createToken('spa')->plainTextToken,
            'user' => $this->payload($user),
        ], 201);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
            'role' => 'required|in:patient,medecin',
        ]);

        $user = User::where('email', $data['email'])->where('role', $data['role'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Identifiants incorrects pour cet espace.'],
            ]);
        }

        return response()->json([
            'token' => $user->createToken('spa')->plainTextToken,
            'user' => $this->payload($user),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Déconnecté.']);
    }

    public function me(Request $request)
    {
        return response()->json($this->payload($request->user()));
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:30',
            'date_naissance' => 'nullable|date|before:today',
            'sexe' => 'nullable|in:M,F',
            'groupe_sanguin' => 'nullable|string|max:3',
            'adresse' => 'nullable|string|max:255',
            'allergies' => 'nullable|string',
            'antecedents' => 'nullable|string',
            'specialite' => 'nullable|string|max:120',
        ]);

        $user->update(['name' => $data['name'], 'phone' => $data['phone'] ?? null]);

        if ($user->role === 'patient') {
            $user->patient()->update([
                'date_naissance' => $data['date_naissance'] ?? null,
                'sexe' => $data['sexe'] ?? null,
                'groupe_sanguin' => $data['groupe_sanguin'] ?? null,
                'adresse' => $data['adresse'] ?? null,
                'allergies' => $data['allergies'] ?? null,
                'antecedents' => $data['antecedents'] ?? null,
            ]);
        } elseif ($user->role === 'medecin' && ! empty($data['specialite'])) {
            $user->medecin()->update(['specialite' => $data['specialite']]);
        }

        return response()->json($this->payload($user->fresh()));
    }

    private function payload(User $user): array
    {
        $user->load($user->role === 'patient' ? 'patient' : 'medecin');

        return $user->toArray();
    }
}
