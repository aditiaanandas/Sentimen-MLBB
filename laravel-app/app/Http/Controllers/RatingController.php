<?php

namespace App\Http\Controllers;

use App\Models\RatingApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RatingController extends Controller
{
    /**
     * Display the rating page for players.
     */
    public function index()
    {
        // Calculate average app stars
        $averageRating = RatingApp::avg('rating') ?? 0;
        
        // Count total reviews
        $totalRatings = RatingApp::count();

        // Get current user's submitted rating
        $myRating = RatingApp::where('user_id', Auth::id())->first();

        // Get reviews from other players (limit to 10 latest)
        $otherRatings = RatingApp::where('user_id', '!=', Auth::id())
            ->with('user')
            ->latest()
            ->take(10)
            ->get();

        return view('rating', compact('averageRating', 'totalRatings', 'myRating', 'otherRatings'));
    }

    /**
     * Store a newly created rating in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'nullable|string|max:500',
        ]);

        // Prevent duplicate ratings (respecting the unique user_id database constraint)
        $exists = RatingApp::where('user_id', Auth::id())->exists();
        if ($exists) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda sudah memberikan rating sebelumnya.'
                ], 400);
            }
            return redirect()->route('rating.index')
                ->with('error', 'Anda sudah memberikan rating sebelumnya.');
        }

        RatingApp::create([
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Rating berhasil disimpan.'
            ]);
        }

        return redirect()->route('rating.index')
            ->with('success', 'Terima kasih! Ulasan Anda berhasil dikirim.');
    }
}
