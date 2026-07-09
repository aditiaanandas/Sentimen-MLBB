<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Exception;

class FlaskService
{
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = config('services.flask.url');
    }

    /**
     * Kirim teks ke Flask API untuk diprediksi.
     *
     * @param string $teks       Teks ulasan dari user
     * @param string $algoritma  'rf' atau 'knn'
     * @return array{hasil: string, confidence: float|null, teks_bersih: string}
     * @throws Exception
     */
    public function predict(string $teks, string $algoritma): array
    {
        $response = Http::timeout(15)->post("{$this->baseUrl}/predict", [
            'teks' => $teks,
            'algoritma' => $algoritma,
        ]);

        if ($response->failed()) {
            throw new Exception(
                'Flask API gagal merespons: ' . $response->status() . ' - ' . $response->body()
            );
        }

        $data = $response->json();

        if (isset($data['error'])) {
            throw new Exception('Flask API error: ' . $data['error']);
        }

        return $data;
    }
}