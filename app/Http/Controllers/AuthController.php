<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Profile;

class AuthController extends Controller
{
    public function showRegistrationForm()
    {
        return view('register');
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:client,prestataire,admin',
            'privacy_policy' => 'required|accepted',
        ], [
            'privacy_policy.required' => 'Vous devez accepter la politique de confidentialité pour continuer.',
            'privacy_policy.accepted' => 'Veuillez accepter la politique de confidentialité.',
            'password.required' => 'Le mot de passe est obligatoire.',
            'password.string' => 'Le mot de passe doit être une chaîne de caractères.',
            'password.min' => 'Le mot de passe doit contenir au moins :min caractères.',
            'password.confirmed' => 'La confirmation du mot de passe ne correspond pas.',
            'email.unique' => 'Un utilisateur avec cet email existe déjà.',
            'email.email' => 'Veuillez fournir une adresse email valide.',
            'name.required' => 'Le nom est obligatoire.',
            'role.required' => 'Veuillez sélectionner un rôle (client, prestataire ou administrateur).',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        // Create profile for the user
        $user->profile()->create([
            'role' => $request->role,
        ]);

        Auth::login($user);

        // Redirect based on role
        if ($request->role === 'prestataire') {
            return redirect()->route('prestataire.dashboard')->with('success', 'Inscription réussie ! Bienvenue sur votre espace prestataire.');
        } else {
            return redirect()->route('client.dashboard')->with('success', 'Inscription réussie ! Bienvenue sur votre espace client.');
        }
    }

    public function showLoginForm()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => "L'email est obligatoire.",
            'email.email' => "Veuillez fournir une adresse email valide.",
            'password.required' => "Le mot de passe est obligatoire.",
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Check user role to redirect appropriately
            $user = Auth::user();
            
            if ($user->role === 'prestataire') {
                return redirect()->intended(route('prestataire.dashboard'))->with('success', 'Connexion réussie ! Bienvenue sur votre espace prestataire.');
            } else {
                return redirect()->intended(route('client.dashboard'))->with('success', 'Connexion réussie ! Bienvenue sur votre espace client.');
            }
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'Vous avez été déconnecté avec succès.');
    }
}