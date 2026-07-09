<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RatingApp;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /**
     * Display rating analytics and logs for admins.
     */
    public function index()
    {
        $averageRating = RatingApp::avg('rating') ?? 0;
        $totalRatings = RatingApp::count();

        // Calculate star distribution counts and percentages
        $distribution = [];
        for ($i = 5; $i >= 1; $i--) {
            $count = RatingApp::where('rating', $i)->count();
            $percentage = $totalRatings > 0 ? round(($count / $totalRatings) * 100, 1) : 0;
            $distribution[$i] = [
                'count' => $count,
                'percentage' => $percentage
            ];
        }

        $riwayat = RatingApp::with('user')
            ->latest()
            ->paginate(10);

        return view('admin.rating', compact('averageRating', 'totalRatings', 'distribution', 'riwayat'));
    }

    /**
     * Remove a user rating review.
     */
    public function destroy(string $id)
    {
        $rating = RatingApp::findOrFail($id);
        $rating->delete();

        return redirect()->route('admin.rating.index')
            ->with('success', 'Ulasan rating berhasil dihapus oleh admin.');
    }
}
