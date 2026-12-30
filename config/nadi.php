<?php

return [
    // Batas kategori pada skala 1-5 (dipakai ScoringService)
    'band_low_max' => 2.33,   // <= ini  => Kurang
    'band_mid_max' => 3.66,   // <= ini  => Cukup, di atasnya Baik

    // Batas status kesehatan pada skala 0-100 (skor 1-5 dikali 20)
    'status_good_min' => 75,
    'status_fair_min' => 50,

    // Kata sandi akun admin awal (hanya dipakai saat akun dibuat pertama kali)
    'admin_password' => env('NADI_ADMIN_PASSWORD'),

    // Tampilkan peringkat UMKM lain (nama usaha) di dashboard
    'show_ranking' => env('NADI_SHOW_RANKING', true),

    'factors' => [
        1 => ['key' => 'ov',  'name' => 'Nilai Organisasi',      'desc' => 'Budaya kerja, rasa saling percaya, dan kerja sama tim di dalam usaha.'],
        2 => ['key' => 'ldi', 'name' => 'Keterlibatan Pemimpin', 'desc' => 'Seberapa aktif pemimpin hadir dalam pekerjaan dan pembinaan karyawan.'],
        3 => ['key' => 'ins', 'name' => 'Sumber Daya Institusi', 'desc' => 'Legalitas, bantuan pemerintah, kemitraan, pemasaran digital, dan sumber modal.'],
        4 => ['key' => 'ops', 'name' => 'Stabilitas Operasional','desc' => 'Kelancaran gaji, peralatan, pasokan, permintaan, dan hubungan pelanggan.'],
        5 => ['key' => 'weq', 'name' => 'Kualitas Tempat Kerja', 'desc' => 'Keselamatan, jam kerja, beban kerja, dan kenyamanan lingkungan kerja.'],
        6 => ['key' => 'ect', 'name' => 'Kinerja Ekonomi',       'desc' => 'Jangkauan pasar, pertumbuhan penjualan, kewajiban, dan arus kas.'],
    ],

    // Webhook n8n untuk prediksi cepat (lihat n8n/nadi-predict-workflow.json)
    'n8n' => [
        'predict_url' => env('N8N_PREDICT_URL'),
        'secret' => env('N8N_WEBHOOK_SECRET'),
        'timeout' => 10,
    ],

    // Asisten AI pemandu penggunaan Nadi (memanggil API model bahasa langsung dari Laravel).
    // provider: 'gemini' (ada paket gratis) atau 'anthropic' (Claude, berbayar).
    'chatbot' => [
        'provider' => env('CHATBOT_PROVIDER', 'gemini'),
        'gemini' => [
            'api_key' => env('GEMINI_API_KEY'),
            'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
            'max_tokens' => 1500, // model Gemini memakai sebagian token untuk "berpikir"
        ],
        'anthropic' => [
            'api_key' => env('ANTHROPIC_API_KEY'),
            'model' => env('CHATBOT_MODEL', 'claude-haiku-5-5'),
            'max_tokens' => 600,
        ],
        'timeout' => 30,
        'max_message_chars' => 500,
        'history_limit' => 10,
    ],

    'industries' => [1 => 'Makanan dan Minuman (F&B)', 2 => 'Fashion', 3 => 'Wholesale & Retail'],
    'ages'       => [1 => 'Kurang dari 1 tahun', 2 => '1 sampai 3 tahun', 3 => 'Lebih dari 3 tahun'],
];
