<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prediksi;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Prediksi::with(['user', 'algoritma', 'feedback']);

        // Filter by search keyword (Ulasan / User Name / User Email)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('teks_asli', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by algorithm
        if ($request->filled('algorithm')) {
            $query->where('algoritma_id', $request->input('algorithm'));
        }

        // Filter by sentiment
        if ($request->filled('sentiment')) {
            $query->where('hasil_prediksi', $request->input('sentiment'));
        }

        // Filter by Date Range (created_at)
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->input('start_date'));
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->input('end_date'));
        }

        // Calculate dynamic, filtered summary statistics
        $totalPengujian = (clone $query)->count();
        $totalPositif = (clone $query)->where('hasil_prediksi', 'positif')->count();
        $totalNegatif = (clone $query)->where('hasil_prediksi', 'negatif')->count();

        $rfCount = (clone $query)->whereHas('algoritma', function ($q) {
            $q->where('nama', 'Random Forest');
        })->count();
        $knnCount = (clone $query)->whereHas('algoritma', function ($q) {
            $q->where('nama', 'K-Nearest Neighbor');
        })->count();
        
        $popularAlgo = ($rfCount >= $knnCount && $rfCount > 0) ? 'Random Forest' : (($knnCount > 0) ? 'KNN' : '-');

        // Paginate results with query string parameters preserved
        $riwayat = $query->latest()->paginate(10)->withQueryString();

        // Get list of algorithms for dropdown
        $algorithms = \App\Models\Algoritma::all();

        return view('admin.history', compact(
            'riwayat',
            'totalPengujian',
            'totalPositif',
            'totalNegatif',
            'popularAlgo',
            'algorithms'
        ));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $prediksi = Prediksi::findOrFail($id);
        $prediksi->delete();

        return redirect()->route('admin.history.index')
            ->with('success', 'Riwayat pengujian berhasil dihapus.');
    }
}
