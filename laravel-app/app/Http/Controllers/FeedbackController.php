<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use App\Models\Prediksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /**
     * Store user feedback for a prediction.
     * Called via fetch() from the dashboard popup.
     */
    public function store(Request $request)
    {
        $request->validate([
            'prediksi_id' => 'required|exists:prediksi,id',
            'status' => 'required|in:benar,salah',
        ]);

        // Check that the prediction belongs to the current user
        $prediksi = Prediksi::where('id', $request->prediksi_id)
            ->where('user_id', Auth::id())
            ->first();

        if (!$prediksi) {
            return response()->json([
                'success' => false,
                'message' => 'Prediksi tidak ditemukan atau bukan milik Anda.'
            ], 403);
        }

        // Prevent duplicate feedback (1 feedback per prediction)
        $exists = Feedback::where('prediksi_id', $request->prediksi_id)->exists();
        if ($exists) {
            return response()->json([
                'success' => false,
                'message' => 'Anda sudah memberikan feedback untuk prediksi ini.'
            ], 409);
        }

        Feedback::create([
            'prediksi_id' => $request->prediksi_id,
            'user_id' => Auth::id(),
            'status' => $request->status,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Terima kasih atas feedback Anda!'
        ]);
    }
}
