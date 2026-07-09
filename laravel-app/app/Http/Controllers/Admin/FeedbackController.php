<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    /**
     * Display feedback analytics and logs for admins.
     */
    public function index(Request $request)
    {
        $query = Feedback::with(['prediksi.algoritma', 'prediksi.user', 'user']);

        // Filter by algorithm (via prediksi relationship)
        if ($request->filled('algorithm')) {
            $query->whereHas('prediksi', function ($q) use ($request) {
                $q->where('algoritma_id', $request->input('algorithm'));
            });
        }

        // Filter by feedback status (benar / salah)
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by Date Range (created_at)
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // Calculate dynamic, filtered summary statistics
        $totalFeedback = (clone $query)->count();
        $totalBenar = (clone $query)->where('status', 'benar')->count();
        $totalSalah = (clone $query)->where('status', 'salah')->count();
        $akurasiPersepsi = $totalFeedback > 0 ? round(($totalBenar / $totalFeedback) * 100, 1) : 0;

        // Paginate results with query string parameters preserved
        $feedbacks = $query->latest()->paginate(10)->withQueryString();

        // Get list of algorithms for dropdown
        $algorithms = \App\Models\Algoritma::all();

        return view('admin.feedback', compact(
            'feedbacks',
            'totalFeedback',
            'totalBenar',
            'totalSalah',
            'akurasiPersepsi',
            'algorithms'
        ));
    }
}
