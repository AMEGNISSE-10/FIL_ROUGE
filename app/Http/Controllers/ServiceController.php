<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\User;
use App\Models\Service;
use App\Models\Review;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Auth::user()->services()->withCount('reviews')->paginate(10);
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('publier-service');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'estimated_duration' => 'nullable|integer|min:1',
            'tags' => 'nullable|array',
            'service_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.max' => 'Le titre ne doit pas dépasser :max caractères.',
            'category.required' => 'La catégorie est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'requirements.string' => 'Les prérequis doivent être une chaîne de caractères.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix doit être supérieur ou égal à :min.',
            'estimated_duration.Integer' => 'La durée estimée doit être un nombre entier.',
            'estimated_duration.min' => 'La durée estimée doit être supérieure ou égale à :min.',
            'tags.array' => 'Les tags doivent être sous forme de liste.',
            'service_image.image' => 'Le fichier doit être une image.',
            'service_image.mimes' => "L'image doit être de type jpeg, png, jpg ou gif.",
            'service_image.max' => "L'image ne doit pas dépasser :max kilo-octets.",
        ]);

        // Handle service image upload
        $imagePath = null;
        if ($request->hasFile('service_image')) {
            $imagePath = $request->file('service_image')->store('services', 'public');
        }

        $serviceData = $request->only([
            'title', 'category', 'description', 'requirements', 
            'price', 'estimated_duration'
        ]);

        $serviceData['user_id'] = Auth::id();
        $serviceData['service_image'] = $imagePath;
        $serviceData['status'] = 'published'; // Set to published by default

        // Process tags as JSON if provided
        if ($request->has('tags')) {
            $serviceData['tags'] = json_encode($request->tags);
        }

        $service = Service::create($serviceData);

        return redirect()->route('prestataire.services.index')->with('success', 'Votre service a été publié avec succès !');
    }

    public function show($id)
    {
        $service = Service::findOrFail($id);
        $reviews = $service->reviews()->with('user')->get();
        return view('services.show', compact('service', 'reviews'));
    }

    public function edit($id)
    {
        $service = Service::findOrFail($id);
        
        // Ensure user owns the service
        if ($service->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);
        
        // Ensure user owns the service
        if ($service->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'price' => 'nullable|numeric|min:0',
            'estimated_duration' => 'nullable|integer|min:1',
            'tags' => 'nullable|array',
            'service_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.string' => 'Le titre doit être une chaîne de caractères.',
            'title.max' => 'Le titre ne doit pas dépasser :max caractères.',
            'description.required' => 'La description est obligatoire.',
            'description.string' => 'La description doit être une chaîne de caractères.',
            'requirements.string' => 'Les prérequis doivent être une chaîne de caractères.',
            'price.numeric' => 'Le prix doit être un nombre.',
            'price.min' => 'Le prix doit être supérieur ou égal à :min.',
            'estimated_duration.Integer' => 'La durée estimée doit être un nombre entier.',
            'estimated_duration.min' => 'La durée estimée doit être supérieure ou égale à :min.',
            'tags.array' => 'Les tags doivent être sous forme de liste.',
            'service_image.image' => 'Le fichier doit être une image.',
            'service_image.mimes' => "L'image doit être de type jpeg, png, jpg ou gif.",
            'service_image.max' => "L'image ne doit pas dépasser :max kilo-octets.",
        ]);

        // Handle service image upload
        if ($request->hasFile('service_image')) {
            // Delete old image if exists
            if ($service->service_image) {
                Storage::disk('public')->delete($service->service_image);
            }
            
            $imagePath = $request->file('service_image')->store('services', 'public');
            $service->service_image = $imagePath;
        }

        $serviceData = $request->only([
            'title', 'description', 'requirements', 
            'price', 'estimated_duration'
        ]);

        // Process tags as JSON if provided
        if ($request->has('tags')) {
            $serviceData['tags'] = json_encode($request->tags);
        }

        $service->update($serviceData);

        return redirect()->route('prestataire.services.index')->with('success', 'Votre service a été mis à jour avec succès !');
    }

    public function destroy($id)
    {
        $service = Service::findOrFail($id);
        
        // Ensure user owns the service
        if ($service->user_id !== Auth::id()) {
            abort(403);
        }

        // Delete image if exists
        if ($service->service_image) {
            Storage::disk('public')->delete($service->service_image);
        }

        $service->delete();

        return redirect()->route('prestataire.services.index')->with('success', 'Service deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $minPrice = $request->input('min_price');
        $maxPrice = $request->input('max_price');
        $minRating = $request->input('min_rating');

        $servicesQuery = Service::where('status', 'published')
            ->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('requirements', 'LIKE', "%{$query}%");
            });

        if ($minPrice) {
            $servicesQuery->where('price', '>=', $minPrice);
        }

        if ($maxPrice) {
            $servicesQuery->where('price', '<=', $maxPrice);
        }

        if ($minRating) {
            $servicesQuery->whereHas('reviews', function($q) use ($minRating) {
                $q->selectRaw('avg(rating) as average_rating')
                  ->groupBy('service_id')
                  ->havingRaw('average_rating >= ?', [$minRating]);
            });
        }

        $services = $servicesQuery->with('user.profile')
            ->withCount(['reviews as average_rating' => function($query) {
                $query->select(\DB::raw('coalesce(avg(rating),0)'));
            }])
            ->paginate(12);

        return view('recherche', compact('services'));
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'service_id' => 'required|exists:services,id',
            'rating' => 'required|integer|between:1,5',
            'comment' => 'nullable|string',
        ], [
            'service_id.required' => 'L\'identifiant du service est obligatoire.',
            'service_id.exists' => 'Le service sélectionné n\'existe pas.',
            'rating.required' => 'La note est obligatoire.',
            'rating.integer' => 'La note doit être un nombre entier.',
            'rating.between' => 'La note doit être comprise entre :min et :max.',
            'comment.string' => 'Le commentaire doit être une chaîne de caractères.',
        ]);

        // Check if user has already reviewed this service
        $existingReview = Review::where('user_id', Auth::id())
            ->where('service_id', $request->service_id)
            ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already reviewed this service.');
        }

        Review::create([
            'user_id' => Auth::id(),
            'reviewee_id' => Service::findOrFail($request->service_id)->user_id,
            'service_id' => $request->service_id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        return redirect()->back()->with('success', 'Review submitted successfully!');
    }
}
