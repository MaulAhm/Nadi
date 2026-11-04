<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

/**
 * Prediksi cepat: tiga langkah seperti di dokumen.
 * Browser -> Laravel (validasi) -> webhook n8n (hitung) -> balasan JSON.
 * Browser tidak pernah memanggil n8n langsung, jadi tidak ada CORS dan
 * alamat serta secret webhook tidak terlihat pengunjung.
 */
class PredictionController extends Controller
{
    /** Kunci input sesuai dokumen => label di formulir. */
    public const FACTORS = [
        'sumber_daya' => 'Sumber Daya Institusi',
        'kepemimpinan' => 'Keterlibatan Pemimpin',
        'lingkungan_kerja' => 'Kualitas Tempat Kerja',
        'nilai_organisasi' => 'Nilai Organisasi',
        'stabilitas' => 'Stabilitas Operasional',
        'kinerja' => 'Kinerja Ekonomi',
    ];

    public function show()
    {
        $umkm = $this->ownUmkm();

        return Inertia::render('Prediction/Index', [
            'factors' => collect(self::FACTORS)->map(fn ($label, $key) => ['key' => $key, 'label' => $label])->values(),
            // ID usaha Nadi (numerik) ditampilkan dalam format UMKMXXX seperti di dokumen.
            'defaultId' => $umkm ? sprintf('UMKM%03d', $umkm->id) : '',
            'configured' => (bool) config('nadi.n8n.predict_url'),
        ]);
    }

    public function predict(Request $request)
    {
        $url = config('nadi.n8n.predict_url');

        if (! $url) {
            return response()->json(['success' => false, 'errors' => ['Alamat webhook n8n belum diatur (N8N_PREDICT_URL).']], 503);
        }

        $rules = ['id_umkm' => ['required', 'regex:/^UMKM\d{3}$/']];
        foreach (array_keys(self::FACTORS) as $factor) {
            $rules[$factor] = ['required', 'integer', 'between:1,5'];
        }

        $data = $request->validate($rules, [
            'id_umkm.regex' => 'ID UMKM harus berformat UMKMXXX, contoh UMKM001.',
            '*.required' => 'Kolom ini wajib diisi.',
            '*.integer' => 'Skor harus bilangan bulat.',
            '*.between' => 'Skor harus antara 1 dan 5.',
        ]);

        try {
            $response = Http::timeout(config('nadi.n8n.timeout'))
                ->acceptJson()
                ->withHeaders(array_filter(['X-Nadi-Secret' => config('nadi.n8n.secret')]))
                ->post($url, $data);
        } catch (ConnectionException $e) {
            Log::warning('Webhook n8n tidak terjangkau: '.$e->getMessage());

            return response()->json(['success' => false, 'errors' => ['Layanan prediksi tidak dapat dihubungi.']], 502);
        }

        // n8n menolak masukan dengan 400 + {success:false, errors:[...]}
        if ($response->status() === 400 && $response->json('success') === false) {
            return response()->json($response->json(), 422);
        }

        if ($response->failed() || $response->json('success') !== true) {
            Log::warning('Webhook n8n membalas tidak terduga', ['status' => $response->status()]);

            return response()->json(['success' => false, 'errors' => ['Layanan prediksi sedang bermasalah. Coba lagi nanti.']], 502);
        }

        return response()->json($response->json());
    }
}
