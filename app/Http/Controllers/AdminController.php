<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use App\Models\Message;
use App\Models\Offer;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_clients' => User::where('role', 'client')->count(),
            'total_prestataires' => User::where('role', 'prestataire')->count(),
            'total_offers' => Offer::count(),
            'total_services' => Service::count(),
            'total_messages' => Message::count(),
        ];

        $recentUsers = User::with('profile')->latest()->take(5)->get();
        $recentServices = Service::with('user')->latest()->take(5)->get();
        $recentOffers = Offer::with('user')->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentUsers', 'recentServices', 'recentOffers'));
    }

    // User Management
    public function users(Request $request)
    {
        $role = $request->query('role');
        $query = User::with('profile');
        
        if ($role) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(10);
        return view('admin.users.index', compact('users', 'role'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:client,prestataire',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 'active',
        ]);

        $user->profile()->create(['role' => $request->role]);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:client,prestataire',
            'status' => 'required|in:active,suspended',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'status' => $request->status,
        ]);

        if ($request->filled('password')) {
            $user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function deleteUser(User $user)
    {
        $user->delete();
        return redirect()->back()->with('success', 'Utilisateur supprimé avec succès.');
    }

    public function toggleUserStatus(User $user)
    {
        $user->status = ($user->status === 'active') ? 'suspended' : 'active';
        $user->save();
        
        $msg = $user->status === 'active' ? 'activé' : 'suspendu';
        return redirect()->back()->with('success', "Utilisateur $msg avec succès.");
    }

    // Service Management (Keeping for consistency, though User requested Offers)
    public function services()
    {
        $services = Service::with('user')->latest()->paginate(10);
        return view('admin.services.index', compact('services'));
    }

    public function editService(Service $service)
    {
        return view('admin.services.edit', compact('service'));
    }

    public function updateService(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric',
            'category' => 'nullable|string|max:100',
        ]);

        $service->update($request->only(['title', 'description', 'price', 'category']));

        return redirect()->route('admin.services.index')->with('success', 'Service mis à jour avec succès.');
    }

    public function deleteService(Service $service)
    {
        $service->delete();
        return redirect()->back()->with('success', 'Service supprimé avec succès.');
    }

    // Offer Management
    public function offers()
    {
        $offers = Offer::with('user')->latest()->paginate(10);
        return view('admin.offers.index', compact('offers'));
    }

    public function editOffer(Offer $offer)
    {
        return view('admin.offers.edit', compact('offer'));
    }

    public function updateOffer(Request $request, Offer $offer)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'budget' => 'required|numeric',
        ]);

        $offer->update($request->only(['title', 'description', 'budget']));

        return redirect()->route('admin.offers.index')->with('success', 'Offre mise à jour avec succès.');
    }

    public function deleteOffer(Offer $offer)
    {
        $offer->delete();
        return redirect()->back()->with('success', 'Offre supprimée avec succès.');
    }
}