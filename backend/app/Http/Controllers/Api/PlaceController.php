<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function index(Request $request)
    {
        $query = Place::query();

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->sub_category) {
            $query->where('sub_category', $request->sub_category);
        }

        if ($request->country) {
            $query->where('country', $request->country);
        }

        if ($request->city) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }

        if ($request->price_range) {
            $query->where('price_range', $request->price_range);
        }

        if ($request->featured) {
            $query->where('is_featured', true);
        }

        $places = $query->orderBy('rating', 'desc')->paginate(20);

        return response()->json($places);
    }

    public function show($id)
    {
        $place = Place::findOrFail($id);
        return response()->json($place);
    }

    public function search(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:2',
        ]);

        $places = Place::where('name', 'like', '%' . $request->query . '%')
            ->orWhere('description', 'like', '%' . $request->query . '%')
            ->orWhere('city', 'like', '%' . $request->query . '%')
            ->orderBy('rating', 'desc')
            ->paginate(20);

        return response()->json($places);
    }

    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'nullable|numeric|min:1|max:50',
        ]);

        $lat = $request->latitude;
        $lng = $request->longitude;
        $radius = $request->radius ?? 10;

        $places = Place::selectRaw(
            "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance",
            [$lat, $lng, $lat]
        )
            ->having('distance', '<', $radius)
            ->orderBy('distance')
            ->paginate(20);

        return response()->json($places);
    }

    public function aiSuggestions(Request $request)
    {
        $request->validate([
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'preferences' => 'nullable|array',
        ]);

        $query = Place::query();

        // Apply user preferences if provided
        if ($request->preferences) {
            $categories = $request->preferences['categories'] ?? [];
            $priceRange = $request->preferences['price_range'] ?? null;

            if (!empty($categories)) {
                $query->whereIn('category', $categories);
            }

            if ($priceRange) {
                $query->where('price_range', '<=', $priceRange);
            }
        }

        // Get featured and highly rated places
        $places = $query->orderByDesc('rating')
            ->orderByDesc('is_featured')
            ->limit(10)
            ->get();

        // If user has location, prioritize nearby
        if ($request->latitude && $request->longitude) {
            $lat = $request->latitude;
            $lng = $request->longitude;

            $places = $places->sortBy(function ($place) use ($lat, $lng) {
                return $this->calculateDistance($lat, $lng, $place->latitude, $place->longitude);
            });
        }

        return response()->json(['suggestions' => $places->values()]);
    }

    public function addFavorite(Request $request)
    {
        $request->validate([
            'place_id' => 'required|exists:places,id',
        ]);

        $user = $request->user();
        $user->favorites()->syncWithoutDetaching([$request->place_id]);

        return response()->json(['message' => 'Added to favorites']);
    }

    public function removeFavorite(Request $request, $id)
    {
        $request->user()->favorites()->detach($id);
        return response()->json(['message' => 'Removed from favorites']);
    }

    public function favorites(Request $request)
    {
        $favorites = $request->user()->favorites()->paginate(20);
        return response()->json($favorites);
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
