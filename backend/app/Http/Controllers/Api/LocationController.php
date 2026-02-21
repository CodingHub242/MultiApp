<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LocationHistory;
use App\Models\Place;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function recordVisit(Request $request)
    {
        $request->validate([
            'place_id' => 'required|exists:places,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $place = Place::findOrFail($request->place_id);
        $user = $request->user();

        // Calculate distance between user and place
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $place->latitude,
            $place->longitude
        );

        // Only record if within 100 meters
        if ($distance > 0.1) {
            return response()->json([
                'message' => 'You are not at this location',
                'distance' => $distance,
            ], 400);
        }

        // Check if already visited today
        $alreadyVisited = LocationHistory::where('user_id', $user->id)
            ->where('place_id', $request->place_id)
            ->whereDate('visited_at', now()->toDateString())
            ->exists();

        if ($alreadyVisited) {
            return response()->json(['message' => 'Already visited today']);
        }

        // Record the visit
        $visit = LocationHistory::create([
            'user_id' => $user->id,
            'place_id' => $request->place_id,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'visited_at' => now(),
        ]);

        return response()->json([
            'visit' => $visit,
            'message' => 'Visit recorded successfully',
        ]);
    }

    public function verifyVisit(Request $request)
    {
        $request->validate([
            'place_id' => 'required|exists:places,id',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $place = Place::findOrFail($request->place_id);
        $user = $request->user();

        // Calculate distance
        $distance = $this->calculateDistance(
            $request->latitude,
            $request->longitude,
            $place->latitude,
            $place->longitude
        );

        // Must be within 50 meters to claim reward
        if ($distance > 0.05) {
            return response()->json([
                'eligible' => false,
                'message' => 'You must be at the location to claim reward',
                'distance' => $distance,
            ]);
        }

        // Check daily limit (3 rewards per day)
        $todayRewards = LocationHistory::where('user_id', $user->id)
            ->where('reward_claimed', true)
            ->whereDate('visited_at', now()->toDateString())
            ->count();

        if ($todayRewards >= 3) {
            return response()->json([
                'eligible' => false,
                'message' => 'You have reached your daily reward limit (3 locations)',
                'rewards_claimed_today' => $todayRewards,
            ]);
        }

        // Check if there's a pending visit
        $visit = LocationHistory::where('user_id', $user->id)
            ->where('place_id', $request->place_id)
            ->where('reward_claimed', false)
            ->whereDate('visited_at', now()->toDateString())
            ->first();

        if (!$visit) {
            // Create a new visit
            $visit = LocationHistory::create([
                'user_id' => $user->id,
                'place_id' => $request->place_id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'visited_at' => now(),
            ]);
        }

        // Award reward
        $rewardAmount = 10.00;
        $visit->update([
            'reward_claimed' => true,
            'reward_amount' => $rewardAmount,
        ]);

        // Update user wallet
        $user->increment('wallet_balance', $rewardAmount);

        return response()->json([
            'eligible' => true,
            'reward_amount' => $rewardAmount,
            'total_rewards_today' => $todayRewards + 1,
            'message' => 'Congratulations! You earned ' . $rewardAmount . ' Cedis',
        ]);
    }

    public function history(Request $request)
    {
        $history = $request->user()
            ->locationHistory()
            ->with('place')
            ->orderByDesc('visited_at')
            ->paginate(20);

        return response()->json($history);
    }

    public function rewards(Request $request)
    {
        $stats = [
            'total_earned' => $request->user()->locationHistory()->sum('reward_amount'),
            'today_earned' => $request->user()
                ->locationHistory()
                ->whereDate('visited_at', now()->toDateString())
                ->where('reward_claimed', true)
                ->sum('reward_amount'),
            'today_visits' => $request->user()
                ->locationHistory()
                ->whereDate('visited_at', now()->toDateString())
                ->count(),
            'today_rewards_claimed' => $request->user()
                ->locationHistory()
                ->whereDate('visited_at', now()->toDateString())
                ->where('reward_claimed', true)
                ->count(),
        ];

        return response()->json($stats);
    }

    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371; // km
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) * sin($dLat / 2) +
            cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
            sin($dLng / 2) * sin($dLng / 2);
        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
        return $earthRadius * $c;
    }
}
