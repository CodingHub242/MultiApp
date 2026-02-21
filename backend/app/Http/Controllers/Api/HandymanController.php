<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Handyman;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HandymanController extends Controller
{
    public function index(Request $request)
    {
        $query = Handyman::with('user')->where('is_verified', true);

        if ($request->category) {
            $query->where('category', $request->category);
        }

        if ($request->location) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        $handymen = $query->orderByDesc('rating')->orderByDesc('reviews_count')->paginate(20);

        return response()->json($handymen);
    }

    public function show($id)
    {
        $handyman = Handyman::with(['user', 'reviews.user'])->findOrFail($id);
        return response()->json($handyman);
    }

    public function categories()
    {
        return response()->json(Handyman::categories());
    }

    public function apply(Request $request)
    {
        $request->validate([
            'category' => 'required|string',
            'skills' => 'nullable|array',
            'experience' => 'nullable|integer',
            'hourly_rate' => 'nullable|numeric',
            'location' => 'nullable|string',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'phone' => 'required|string',
            'bio' => 'nullable|string',
            'id_card' => 'required|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'certifications' => 'nullable|array',
            'certifications.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        $user = $request->user();

        // Check if user already has a pending application
        if ($user->handyman && !$user->handyman->is_verified) {
            return response()->json(['message' => 'You already have a pending application'], 400);
        }

        // Upload ID card
        $idCardPath = $request->file('id_card')->store('handymen/documents', 'public');

        // Upload certifications if any
        $certificationPaths = [];
        if ($request->hasFile('certifications')) {
            foreach ($request->file('certifications') as $cert) {
                $certificationPaths[] = $cert->store('handymen/certifications', 'public');
            }
        }

        $handyman = Handyman::create([
            'user_id' => $user->id,
            'category' => $request->category,
            'skills' => $request->skills,
            'experience' => $request->experience,
            'hourly_rate' => $request->hourly_rate,
            'location' => $request->location,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'phone' => $request->phone,
            'bio' => $request->bio,
            'id_card_path' => $idCardPath,
            'certification_paths' => $certificationPaths,
            'is_verified' => false,
        ]);

        // Update user role
        $user->update(['role' => 'handyman', 'is_verified' => false]);

        return response()->json([
            'handyman' => $handyman,
            'message' => 'Application submitted successfully. Pending verification.',
        ], 201);
    }

    public function applicationStatus(Request $request)
    {
        $handyman = $request->user()->handyman;

        if (!$handyman) {
            return response()->json(['status' => 'not_applied']);
        }

        return response()->json([
            'status' => $handyman->is_verified ? 'approved' : 'pending',
            'handyman' => $handyman,
        ]);
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'is_verified' => 'required|boolean',
        ]);

        $handyman = Handyman::findOrFail($id);
        $handyman->update(['is_verified' => $request->is_verified]);

        // Update user verification status
        $handyman->user->update(['is_verified' => $request->is_verified]);

        return response()->json([
            'handyman' => $handyman,
            'message' => $request->is_verified ? 'Handyman verified successfully' : 'Handyman verification revoked',
        ]);
    }

    public function addReview(Request $request, $id)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string',
        ]);

        $handyman = Handyman::findOrFail($id);

        $review = Review::create([
            'handyman_id' => $handyman->id,
            'user_id' => $request->user()->id,
            'rating' => $request->rating,
            'comment' => $request->comment,
        ]);

        // Update handyman rating
        $this->updateHandymanRating($handyman);

        return response()->json([
            'review' => $review,
            'message' => 'Review added successfully',
        ], 201);
    }

    private function updateHandymanRating($handyman)
    {
        $reviews = $handyman->reviews;
        $avgRating = $reviews->avg('rating');

        $handyman->update([
            'rating' => $avgRating,
            'reviews_count' => $reviews->count(),
        ]);
    }
}
