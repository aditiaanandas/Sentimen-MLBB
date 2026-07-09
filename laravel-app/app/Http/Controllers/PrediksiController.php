<?php

namespace App\Http\Controllers;

use App\Http\Requests\PrediksiRequest;
use App\Services\FlaskService;
use App\Models\Prediksi;
use App\Models\Algoritma;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

use Exception;

class PrediksiController extends Controller
{
    protected FlaskService $flaskService;

    public function __construct(FlaskService $flaskService) // flaskService injected
    {
        $this->flaskService = $flaskService; // assigned to $this->flaskService
    }

    public function index(){
        return view('user.prediksi');
    }
    public function store(PrediksiRequest $request){
        $validated = $request->validate();

        try{
            $hasilFlask = $this->flaskService->predict(
                $validated['teks'],
                $validated['algoritma_id']
            );
        }catch(Exception $e){   
            Log::error('Flask API error:'.$e->getMessage());

            return back()
            ->withInput()
            ->withErrors(['teks' =>'Gagal memproses prediksi. Coba lagi nanti.']);
        }
        $namaAlgoritma = $validated['algoritma'] === 'rf' ? 'Random Forest' : 'K-Nearest Neighbor';
        $algoritma = Algoritma::where('nama', $namaAlgoritma)->first();

        $prediksi = Prediksi::create([
            'user_id' => Auth::id(),
            'algoritma_id' => $algoritma->id,
            'teks_asli' => $validated['teks'],
            'teks_bersih' => $hasilFlask['teks_bersih']?? null,
            'hasil_prediksi' => $hasilFlask['hasil'],
            'confidence' => $hasilFlask['confidence']?? null,
        ]);

        return view('user.prediksi', [
            'hasilTerbaru' => $prediksi,
        ]);

    }

    public function riwayat(\Illuminate\Http\Request $request)
    {
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.history.index');
        }

        $query = Prediksi::where('user_id', Auth::id())->with('algoritma', 'feedback');

        // Filter by search keyword (Ulasan)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('teks_asli', 'like', "%{$search}%");
        }

        // Filter by algorithm
        if ($request->filled('algorithm')) {
            $query->where('algoritma_id', $request->input('algorithm'));
        }

        // Filter by sentiment
        if ($request->filled('sentiment')) {
            $query->where('hasil_prediksi', $request->input('sentiment'));
        }

        $riwayat = $query->latest()->paginate(10)->withQueryString();
        $algorithms = \App\Models\Algoritma::all();

        return view('history', compact('riwayat', 'algorithms'));   
    }

    /**
     * Endpoint API untuk Dashboard (menerima AJAX Fetch)
     */
    public function analyzeApi(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'teks' => 'required|string|min:3',
            'algoritma' => 'required|string|in:random_forest,knn',
        ]);

        $algoFlask = $request->algoritma === 'random_forest' ? 'rf' : 'knn';
        
        try {
            // Hit Flask API
            $hasilFlask = $this->flaskService->predict(
                $request->teks,
                $algoFlask
            );
        } catch (\Exception $e) {
            Log::error('Flask API error (Dashboard): ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Gagal terhubung ke Flask API. Pastikan server Flask sudah menyala.'
            ], 500);
        }

        // Cari ID Algoritma di database
        $namaAlgoritma = $request->algoritma === 'random_forest' ? 'Random Forest' : 'K-Nearest Neighbor';
        $algoritma = Algoritma::where('nama', $namaAlgoritma)->first();

        // Simpan ke database Prediksi
        $prediksi = Prediksi::create([
            'user_id' => Auth::id(),
            'algoritma_id' => $algoritma->id,
            'teks_asli' => $request->teks,
            'teks_bersih' => $hasilFlask['teks_bersih'] ?? null,
            'hasil_prediksi' => $hasilFlask['hasil'] ?? 'positif',
            'confidence' => $hasilFlask['confidence'] ?? null,
        ]);

        // Increment analysis count for user if role is user
        $user = Auth::user();
        $shouldShowRating = false;
        
        if ($user && $user->role === 'user') {
            $user->increment('analysis_count');
            
            // Cek apakah sudah pernah rating
            $hasRated = \App\Models\RatingApp::where('user_id', $user->id)->exists();
            
            if (!$hasRated && $user->analysis_count > 0 && $user->analysis_count % 3 === 0) {
                $shouldShowRating = true;
            }
        }

        // Kembalikan response JSON
        return response()->json([
            'success' => true,
            'prediksi_id' => $prediksi->id,
            'hasil' => ucfirst($prediksi->hasil_prediksi),
            'confidence' => $prediksi->confidence ? round($prediksi->confidence * 100, 1) : null,
            'teks_bersih' => $prediksi->teks_bersih,
            'algo_name' => $namaAlgoritma,
            'should_show_rating' => $shouldShowRating
        ]);
    }
}
