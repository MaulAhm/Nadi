# Nadi

Aplikasi penilaian kesehatan UMKM, versi baru dari SiSehat. Logika asesmen sama
(6 faktor, 35 pertanyaan, skor rata-rata, kategori Kurang/Cukup/Baik, rekomendasi
dari faktor terlemah). Yang berbeda: Laravel + Inertia + Vue, SQLite, tampilan baru.

Folder ini adalah **lapisan di atas Laravel baru**, bukan proyek lengkap. Vendor
dan skeleton Laravel tidak ikut karena tidak bisa diunduh di lingkungan pembuatan.

## Pasang

```bash
composer create-project laravel/laravel nadi
cd nadi

# salin isi folder ini ke atas proyek (timpa file yang sama)
#   app/ bootstrap/ config/nadi.php database/ resources/ routes/ tests/
#   package.json vite.config.js .env.example
# hapus tampilan dan CSS bawaan yang tidak dipakai:
rm -f resources/views/welcome.blade.php resources/js/bootstrap.js

composer require inertiajs/inertia-laravel barryvdh/laravel-dompdf
npm install

cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve        # terminal 1
npm run dev              # terminal 2
```

Masuk sebagai `admin` dengan kata sandi dari `NADI_ADMIN_PASSWORD`
(bawaan `ganti-saya-123`, ganti segera). Pemilik usaha mendaftar sendiri di `/daftar`,
lalu menambah karyawan dari menu Tim.

Uji: `php artisan test`

## Pemetaan dari SiSehat

| SiSehat | Nadi |
| --- | --- |
| `DashboardController` (1.003 baris) | dipecah: Dashboard, Factor, Recommendation, Assessment, Umkm, Team |
| `calculateAndSaveScores` (diduplikasi web dan API) | `ScoringService` (murni) + `AssessmentService` |
| login pakai `nama_user` | login pakai `username` |
| jawaban disimpan sebagai teks lalu dipetakan | nilai angka langsung, divalidasi sesuai skala tiap pertanyaan |
| tabel `recommendations` tanpa migrasi dan tanpa isi di repo | migrasi + seeder dengan 18 rekomendasi (6 faktor x 3 kategori) |
| cache manual dengan banyak `Cache::forget` | tanpa cache (SQLite, data kecil) |
| `$e->getMessage()` dikirim ke klien | tidak ada, validasi saja |

## Perilaku yang sengaja berbeda

- Faktor tanpa jawaban bernilai kosong, bukan 1. Di SiSehat faktor kosong dihitung 1 dan menurunkan skor total.
- Dashboard menampilkan hasil sementara (dengan keterangan) saat asesmen dibuka kembali, bukan angka rata-rata asesmen parsial.
- Halaman Rekomendasi diurutkan dari faktor terlemah; di SiSehat dari terkuat.
- Pertanyaan wajib dijawab semua, dan tiap nilai dicek terhadap skala pertanyaannya.
- Penyimpanan jawaban dan penghitungan skor berada dalam satu transaksi.

## Yang dipertahankan sama (perlu keputusan Anda)

- Dua ambang berbeda: kategori per faktor memakai 2,33 dan 3,66 (skala 1-5), sedangkan status di dashboard memakai 50 dan 75 (skala 0-100). Keduanya ada di `config/nadi.php`. 3,66 sama dengan 73, jadi skor 73-74 berkategori Baik di halaman faktor tetapi Cukup di dashboard. Sebaiknya disatukan.
- Peringkat usaha tertinggi dan terendah menampilkan nama usaha lain ke semua pengguna. Matikan dengan `NADI_SHOW_RANKING=false`.
- Hanya satu siklus asesmen per usaha (dibuka kembali saat karyawan ditambah). Belum ada "mulai periode baru"; itu fitur berikutnya yang paling masuk akal untuk melihat tren.

## Belum diuji

Kode ini ditulis tanpa PHP dan tanpa akses jaringan, jadi belum pernah dijalankan.
Yang sudah dicek hanya sintaks `app.js` dan struktur tiap file `.vue`, serta
angka contoh di `ScoringServiceTest`. Jalankan `php artisan test` dan `npm run build`
lebih dulu; kalau ada galat, kemungkinan terbesarnya ketidakcocokan versi paket
(`package.json` dipatok ke Vite 7, plugin Laravel 2, plugin Vue 6).

## Data referensi

- Pertanyaan dan peran penjawab: `database/data/questions.php` (diambil dari `pembagian pertanyaan.txt` dan teks Indonesia di controller SiSehat).
- Rekomendasi: `database/data/recommendations.php`. Teksnya ditulis baru karena isi tabel asli tidak ada di repo; sesuaikan dengan pakar Anda.

## Prediksi cepat lewat n8n (mengikuti dokumen TUTOR_A_MINGGU_1)

Halaman **Prediksi** (menu atas) memakai alur dari dokumen:
formulir (ID UMKM + 6 skor 1-5) -> Laravel `POST /prediksi` -> webhook n8n -> balasan JSON -> hasil tampil.
Perhitungannya dilakukan n8n dengan aturan dokumen: **jumlah 6 faktor (6-30)**,
batas **25 / 19 / 13**, empat status (SANGAT_SEHAT, SEHAT, CUKUP_SEHAT, KURANG_SEHAT), label, rekomendasi, dan warna.

Aturan ini **terpisah** dari skor asesmen Nadi (rata-rata 1-5, tiga kategori). Dua angka itu
tidak akan sama untuk usaha yang sama, dan halaman Prediksi menyebutkan hal itu.

### Pasang di n8n (Docker Desktop)

1. Buka n8n, **Workflows > Import from File**, pilih `n8n/nadi-predict-workflow.json`.
2. Buat credential **Header Auth**: nama header `X-Nadi-Secret`, nilai = string acak panjang.
   Buka node **Webhook**, pilih credential itu pada kolom *Credential for Header Auth*.
3. Salin string yang sama ke `.env` Nadi: `N8N_WEBHOOK_SECRET=...`
4. **Uji dulu:** di node Webhook salin *Test URL* (`.../webhook-test/predict`), taruh di
   `N8N_PREDICT_URL`, klik *Listen for test event* di n8n, lalu kirim dari halaman Prediksi.
   Test URL hanya hidup selama Anda menekan Listen.
5. **Pakai sungguhan:** aktifkan workflow (toggle *Active*), lalu ganti `N8N_PREDICT_URL`
   ke *Production URL* (`.../webhook/predict`).

Alamat dari Nadi: bila Nadi berjalan di komputer Anda dan n8n di Docker dengan port 5678
dipublikasikan, pakai `http://localhost:5678/webhook/predict`. Bila Nadi juga di Docker,
pakai nama service (`http://n8n:5678/webhook/predict`) atau `http://host.docker.internal:5678/...`.

### Perbaikan dari dokumen yang sudah diterapkan di workflow

- Data dibaca dari `$input.first().json.body`, bukan `.json`.
- Skor diubah dengan `Number()` sebelum dijumlahkan (teks "3" akan menjadi "033333" tanpa itu).
- Validasi menolak teks, kosong, desimal, dan di luar 1-5; ID wajib berformat `UMKMXXX`.
- Node Code mengembalikan `[{ json: ... }]`, bukan objek biasa.
- Webhook memakai *Respond: Using 'Respond to Webhook' Node*; kode HTTP 200 untuk berhasil, 400 untuk masukan ditolak.
- Webhook dilindungi Header Auth; browser tidak memanggil n8n langsung (tanpa CORS).

### Yang sengaja tetap seperti dokumen

Nama status dan label dibiarkan persis dokumen. Perhatikan `CUKUP_SEHAT` berlabel "Perlu Intervensi"
dan berwarna merah; pembaca bisa mengira "cukup sehat" berarti aman. Ubah di node Code bila ingin diselaraskan.

### Status pengujian

Kode node Code sudah dijalankan dengan data uji (batas 25/24, 19/18, 13/12, skor teks, masukan tidak valid).
File workflow JSON, kode Laravel, dan halaman Vue **belum** dijalankan di n8n/PHP/browser.
Bila impor ditolak atau node menampilkan galat, buat tiga node itu manual dengan isi dari
`n8n/predict.code.js`. Tes Laravel ada di `tests/Feature/PredictionTest.php` (memakai `Http::fake`, tidak butuh n8n).

## Deploy ke Railway

Repo ini hanya lapisan Nadi, bukan proyek Laravel lengkap. `Dockerfile` membuat rangka Laravel
segar saat build, menimpanya dengan kode ini, memasang paket, membangun aset Vue, dan menjalankannya
dengan FrankenPHP. Tidak perlu PHP atau Composer di komputer Anda. Vercel tidak cocok (tidak menjalankan
PHP, filesystem hanya-baca), jadi putuskan proyek Vercel-nya.

1. **Push** seluruh isi folder ini ke akar repo GitHub (`Dockerfile`, `docker/`, `railway.toml`, `.gitignore`, dan seterusnya).
2. Railway: **New Project > Deploy from GitHub repo**, pilih repo ini. Railway membaca `railway.toml` dan memakai Dockerfile.
3. **Volume:** di service, tab *Settings* (atau klik kanan kanvas > Volume), tambah Volume dengan *Mount Path* `/data`.
   Tanpa ini, database SQLite hilang setiap deploy ulang. Jalankan satu instance saja (jangan menambah replika).
4. **Variables:** isi semua dari `.env.production.example`. Untuk `APP_KEY`:
   - macOS/Linux/Git Bash: `echo "base64:$(openssl rand -base64 32)"`
   - atau lewat Docker: `docker run --rm php:8.4-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"`
5. **Domain:** *Settings > Networking > Generate Domain*, lalu isi `APP_URL` dengan `https://domain-itu`. Deploy ulang.
6. Buka `https://domain-itu/up` (harus tampil halaman sehat), lalu `/masuk` dan masuk sebagai `admin`.
   Segera ganti kata sandi admin.

Sekali jalan, container menjalankan `migrate` dan `db:seed` (aman diulang). Kata sandi admin hanya dipakai saat akun
dibuat pertama kali; mengubah `NADI_ADMIN_PASSWORD` setelahnya tidak mengubah akun yang sudah ada.

### n8n setelah online

Nadi di Railway tidak bisa menjangkau `http://localhost:5678` milik Docker Desktop Anda. `N8N_PREDICT_URL`
harus alamat publik: n8n Cloud, n8n yang di-deploy (Railway punya templat n8n), atau tunnel (Cloudflare Tunnel,
ngrok) ke n8n lokal. Pakai *Production URL* (`.../webhook/predict`) dan pastikan workflow berstatus Active.

### Status

Dockerfile belum pernah dibangun (tidak ada Docker di lingkungan pembuatan). Bila build gagal, kirim log-nya.
Dua titik yang paling mungkin bermasalah: versi PHP (rangka Laravel terbaru bisa meminta PHP lebih baru dari 8.4;
ganti tag `dunglas/frankenphp:1-php8.4`) dan `npm run build` (ini kompilasi pertama untuk file Vue).
Setelah deploy pertama berhasil, sebaiknya commit proyek Laravel lengkap agar versi Laravel tidak ikut berubah tiap build.

## Landing page dan desain baru

- **Beranda publik** di `/` (`app/Http/Controllers/LandingController.php`, `resources/js/Pages/Landing.vue`).
  Pengguna yang sudah masuk langsung dialihkan ke Ringkasan (pemilik, admin) atau Asesmen (karyawan).
  Isi landing adalah HTML statis di dalam berkas Vue; ubah teksnya langsung di sana.
- **Motif "nadi" (denyut):** satu garis denyut tergambar sekali saat beranda dibuka (dimatikan otomatis untuk
  pengguna yang memilih mengurangi gerak), dan penggaris skor menjadi instrumen utama di beranda dan Ringkasan.
- **Komponen baru:** `Logo`, `FactorIcon` (ikon enam faktor), `ScoreRing` (cincin skor di halaman Enam faktor).
  Penggaris skor kini punya label angka di atas penunjuknya.
- **Halaman masuk dan daftar** memakai tata letak dua panel (`Layouts/GuestLayout.vue`).
- **Warna dan jarak** semuanya di bagian `:root` pada `resources/css/app.css`. Warna teks skor sengaja
  lebih gelap dari warna batang (`--t-*` dan `--f-*`) agar terbaca di atas latar muda.
- Angka pada kartu contoh di beranda (68, 84, 71, 52, 36) adalah data contoh dan diberi keterangan "bukan data nyata".
  Jangan diganti dengan klaim statistik tanpa data sungguhan.

Tampilan sudah diperiksa lewat tangkapan layar di lebar desktop dan ponsel memakai HTML statis dengan huruf pengganti
(Bricolage Grotesque dan Instrument Sans dimuat dari Google Fonts saat berjalan sungguhan, jadi bentuk huruf akan sedikit berbeda).
Kompilasi Vue dan alur Inertia belum dijalankan di sini.

## Catatan: dua versi kode n8n

Halaman Prediksi bekerja dengan dua bentuk balasan n8n:
- versi modul KB-2 (Jobsheet 4): `data` berisi `id_umkm`, `total_skor`, `status`, `label`;
- versi lengkap di `n8n/predict.code.js` repo ini: ditambah `warna`, `rekomendasi`, `detail_per_faktor`.

Bila tiga field tambahan tidak ada, halaman memakai warna bawaan per status dan menyembunyikan rekomendasi serta rincian faktor.
