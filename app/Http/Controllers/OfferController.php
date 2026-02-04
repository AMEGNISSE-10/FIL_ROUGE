<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Offer;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    /**
     * Display a listing of the resource (My Offers for Client).
     */
    public function index()
    {
        $offers = Offer::where('user_id', Auth::id())->paginate(10);
        return view('offers.index', compact('offers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('publier-offre');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'budget' => 'required|numeric',
            'description' => 'required|string',
            'offer_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $offerData = [
            'user_id' => Auth::id(),
            'title' => $request->title,
            'category' => $request->category,
            'budget' => $request->budget,
            'description' => $request->description,
            'status' => 'active',
        ];

        if ($request->hasFile('offer_image')) {
            $path = $request->file('offer_image')->store('offers', 'public');
            $offerData['offer_image'] = $path;
        }

        Offer::create($offerData);

        return redirect()->route('client.offers.index')->with('success', 'Votre offre a été publiée avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $offer = Offer::with('user')->findOrFail($id);
        // Note: Reviews relationship logic might need adjustment as reviews were on Service model. 
        // For now, we display the offer details. If offers receive reviews directly, we'd need a morph relationship or separate reviews.
        return view('offers.show', compact('offer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $offer = Offer::where('user_id', Auth::id())->findOrFail($id);
        return view('offers.edit', compact('offer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $offer = Offer::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'budget' => 'required|numeric',
            'description' => 'required|string',
            'offer_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $offerData = [
            'title' => $request->title,
            'category' => $request->category,
            'budget' => $request->budget,
            'description' => $request->description,
        ];

        if ($request->hasFile('offer_image')) {
            if ($offer->offer_image) {
                Storage::disk('public')->delete($offer->offer_image);
            }
            $imagePath = $request->file('offer_image')->store('offers', 'public');
            $offerData['offer_image'] = $imagePath;
        }

        $offer->update($offerData);

        return redirect()->route('client.offers.index')->with('success', 'Votre offre a été mise à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $offer = Offer::where('user_id', Auth::id())->findOrFail($id);
        
        // Delete associated image if exists
        if ($offer->offer_image) {
            Storage::disk('public')->delete($offer->offer_image);
        }
        
        $offer->delete();
        
        return redirect()->route('client.offers.index')->with('success', 'Votre offre a été supprimée avec succès !');
    }

    /**
     * Public search for offers (for providers to find missions).
     */
    public function publicSearch(Request $request)
    {
        $query = $request->input('q');
        $minBudget = $request->input('min_budget');
        $maxBudget = $request->input('max_budget');
        $category = $request->input('category');

        $offersQuery = Offer::where('status', 'active')
            ->with('user');

        if ($query) {
            $offersQuery->where(function($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('description', 'LIKE', "%{$query}%")
                  ->orWhere('requirements', 'LIKE', "%{$query}%");
            });
        }

        if ($minBudget) {
            $offersQuery->where('budget', '>=', $minBudget);
        }

        if ($maxBudget) {
            $offersQuery->where('budget', '<=', $maxBudget);
        }

        if ($category) {
            $offersQuery->where('category', $category);
        }

        $offers = $offersQuery->orderBy('created_at', 'desc')->paginate(12);

        return view('offers.public_search', compact('offers'));
    }
}
