<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $profile = $user->profile;
        return view('mon-profil', compact('profile', 'user'));
    }

    public function viewPublic($id)
    {
        $user = \App\Models\User::findOrFail($id);
        $profile = $user->profile;
        // reuse the same view but with the specific profile
        return view('mon-profil', compact('profile', 'user'));
    }

    public function edit()
    {
        $profile = Auth::user()->profile;
        return view('profile-edit', compact('profile'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'specialty' => 'nullable|string|max:255', // Only for prestataires
            'hourly_rate' => 'nullable|numeric|min:0', // Only for prestataires
            'skills' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'first_name.string' => 'Le prénom doit être une chaîne de caractères.',
            'first_name.max' => 'Le prénom ne doit pas dépasser :max caractères.',
            'last_name.string' => 'Le nom de famille doit être une chaîne de caractères.',
            'last_name.max' => 'Le nom de famille ne doit pas dépasser :max caractères.',
            'bio.string' => 'La biographie doit être une chaîne de caractères.',
            'phone.string' => 'Le numéro de téléphone doit être une chaîne de caractères.',
            'phone.max' => 'Le numéro de téléphone ne doit pas dépasser :max caractères.',
            'address.string' => "L'adresse doit être une chaîne de caractères.",
            'address.max' => "L'adresse ne doit pas dépasser :max caractères.",
            'city.string' => 'La ville doit être une chaîne de caractères.',
            'city.max' => 'La ville ne doit pas dépasser :max caractères.',
            'postal_code.string' => 'Le code postal doit être une chaîne de caractères.',
            'postal_code.max' => 'Le code postal ne doit pas dépasser :max caractères.',
            'specialty.string' => 'La spécialité doit être une chaîne de caractères.',
            'specialty.max' => 'La spécialité ne doit pas dépasser :max caractères.',
            'hourly_rate.numeric' => 'Le tarif horaire doit être un nombre.',
            'hourly_rate.min' => 'Le tarif horaire doit être supérieur ou égal à :min.',
            'skills.array' => 'Les compétences doivent être sous forme de liste.',
            'profile_image.image' => 'Le fichier doit être une image.',
            'profile_image.mimes' => "L'image doit être de type jpeg, png, jpg ou gif.",
            'profile_image.max' => "L'image ne doit pas dépasser :max kilo-octets.",
        ]);

        $user = Auth::user();
        $profile = $user->profile;

        $profileData = $request->only([
            'first_name', 'last_name', 'bio', 'phone', 
            'address', 'city', 'postal_code', 'specialty', 
            'hourly_rate'
        ]);

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($profile->profile_image) {
                Storage::disk('public')->delete($profile->profile_image);
            }
            
            $imagePath = $request->file('profile_image')->store('profiles', 'public');
            $profileData['profile_image'] = $imagePath;
        }

        // Process skills if provided (it comes as a comma-separated string from hidden input)
        if ($request->has('skills')) {
            $skillsArray = array_filter(explode(',', $request->skills));
            $profileData['skills'] = $skillsArray;
        }

        $profile->update($profileData);

        return redirect()->route($user->role . '.profile.show')->with('success', 'Profil mis à jour avec succès !');
    }

    public function clientDashboard()
    {
        $user = Auth::user();
        $stats = [
            'offers_count' => $user->offers()->count(),
            'favorites_count' => 0, // Feature not yet implemented
            'completed_projects_count' => $user->offers()->where('status', 'completed')->count(), 
            'remaining_budget' => 0, // Feature not yet implemented
            'unread_messages_count' => $user->receivedMessages()->where('is_read', false)->count(),
        ];
        
        return view('dashboard-client', compact('stats'));
    }

    public function prestataireDashboard()
    {
        $user = Auth::user();
        $stats = [
            'services_count' => $user->services()->count(),
            'active_projects_count' => $user->services()->whereIn('status', ['active', 'published'])->count(),
            'completed_projects_count' => $user->services()->where('status', 'completed')->count(),
            'pending_orders_count' => $user->services()->where('status', 'pending')->count(),
            'unread_messages_count' => $user->receivedMessages()->where('is_read', false)->count(),
        ];
        
        return view('dashboard-prestataire', compact('stats'));
    }
}