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

## Deploy gratis: Render + Neon

Syarat hosting gratis yang sebenarnya: server web boleh "tidur", tetapi **data tidak boleh hilang**. Render (paket gratis)
tidak punya disk permanen, jadi SQLite di sana akan terhapus setiap deploy ulang atau restart. Karena itu data disimpan di
**PostgreSQL gratis di Neon**, dan Render hanya menjalankan aplikasinya. Aplikasi sudah diuji jalan di PostgreSQL (migrasi,
seeder, dan seluruh tes).

Batas yang perlu diketahui (per Desember 2026, cek ulang di situs masing-masing): Render gratis tidur setelah ~15 menit tanpa
pengunjung dan butuh sekitar satu menit untuk bangun; Neon gratis 1 GB per proyek dan komputenya juga tidur setelah 5 menit
(bangun dalam beberapa detik).

1. **GitHub:** `git add . && git commit -m "..." && git push`. Pastikan `git status` tidak menampilkan `.env`
   (sudah ada di `.gitignore`). Kunci API dan kata sandi hanya boleh diisi di panel hosting, tidak pernah di repo.
2. **Neon:** buat proyek di neon.com. Klik **Connect**, *matikan* "Connection pooling", lalu salin connection string
   (`postgresql://...neon.tech/neondb?sslmode=require`). Itu nilai `DB_URL`.
3. **APP_KEY:** di komputer Anda jalankan `php artisan key:generate --show`, salin hasilnya (`base64:...`).
4. **Render:** *New > Web Service*, hubungkan repo GitHub, *Language: Docker*, *Instance Type: Free*.
   Di **Environment** isi semua variabel dari `.env.production.example` (termasuk `DB_CONNECTION=pgsql`, `DB_URL`,
   `NADI_ADMIN_PASSWORD`, `GEMINI_API_KEY`). Di **Settings > Health Check Path** isi `/up`.
5. Setelah deploy pertama selesai, salin alamat `https://....onrender.com` ke variabel `APP_URL`, simpan (Render deploy ulang).
6. Buka `/up` (harus tampil sehat), lalu `/masuk` dan masuk sebagai `admin`. Segera ganti kata sandi admin.

Build pertama lama (mengunduh paket PHP dan membangun aset Vue). Bila gagal, baca log build di Render.
Bila `NADI_ADMIN_PASSWORD` belum diisi, container sengaja berhenti dengan pesan jelas, supaya repo publik tidak pernah
menghasilkan akun admin dengan kata sandi bawaan.

### Membuka database

- **Di komputer Anda (SQLite):** file `database/database.sqlite`. Buka dengan *DB Browser for SQLite* (gratis), TablePlus,
  atau DBeaver. Tanpa aplikasi tambahan: `php artisan db:show`, `php artisan db:table users`, atau `php artisan tinker`.
- **Di hosting (Neon):** buka proyek di neon.com dan pakai **SQL Editor** atau tampilan tabel di browser. Bisa juga
  memakai DBeaver, pgAdmin, atau TablePlus dengan connection string yang sama.
  Connection string adalah kunci akses penuh ke data UMKM: jangan dibagikan, jangan di-commit.
- Kata sandi pengguna tersimpan ter-hash, bukan teks asli.

### n8n setelah online

Nadi di Render tidak bisa menjangkau `http://localhost:5678` milik komputer Anda. `N8N_PREDICT_URL` harus alamat publik
(*Production URL* `.../webhook/predict`, workflow berstatus Active). Pilihan, dari yang paling mudah:

- **n8n di komputer + tunnel** (mis. `cloudflared tunnel --url http://localhost:5678`): gratis, tetapi hanya hidup selama
  komputer dan tunnel menyala, dan alamat tunnel gratis berganti tiap dijalankan. Set juga `WEBHOOK_URL` di n8n ke alamat
  publik itu agar *Production URL* yang ditampilkan benar.
- **n8n Cloud:** ada masa uji gratis terbatas, setelah itu berbayar.
- **n8n di server sendiri** (VPS atau Railway berbayar): aktif terus.

Tanpa `N8N_PREDICT_URL`, halaman Prediksi menyatakan layanan belum diatur dan bagian lain Nadi tetap normal.

Workflow Telegram dan pemantauan ada di `n8n/nadi-predict-telegram.json` dan `n8n/nadi-pemantauan.json`
(ID chat Telegram dan alamat Nadi diganti placeholder `GANTI_...`; isi ulang setelah impor). Dua hal yang disarankan
setelah impor: aktifkan **Header Auth** di node Webhook (nama header `X-Nadi-Secret`, nilai sama dengan
`N8N_WEBHOOK_SECRET`), dan di workflow pemantauan atur jadwal (mis. tiap 10 menit) serta kirim Telegram hanya saat gagal.

### Alternatif: Railway

Railway tidak lagi gratis penuh (kredit uji sekali, lalu kredit bulanan kecil). Bila tetap dipakai: `railway.toml` sudah ada,
tambah Volume di `/data` dan pakai `DB_CONNECTION=sqlite`, `DB_DATABASE=/data/database.sqlite`, atau arahkan ke Neon seperti di atas.

### Dockerfile

Dockerfile hanya 2 tahap (aset Vue, lalu runtime PHP), karena SnapDeploy paket gratis membatasi maksimal 2 tahap.
Repo ini sudah proyek Laravel lengkap, jadi `composer install` memakai `composer.lock` langsung tanpa membuat rangka baru.

### Status

Dockerfile belum pernah dibangun dengan Docker di lingkungan pembuatan (tidak ada Docker di sana). Yang sudah diuji terpisah:
tahap aset (`npm run build` dari file yang disalin saja), pemeriksaan kebutuhan ekstensi PHP dari `composer.lock`,
`composer install --no-dev`, `package:discover`, `migrate`, `db:seed`, dan `config:cache` pada salinan bersih proyek, serta
seluruh tes di SQLite dan PostgreSQL 16. Bagian yang belum teruji: perintah `install-php-extensions @composer` dan
unduhan image dasar. Bila build gagal, kirim log-nya.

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

## Asisten AI pemandu (chatbot)

Tombol **Tanya Nadi** di pojok kanan bawah (semua halaman setelah masuk) membuka chat yang menjawab cara memakai Nadi.

- **Pengetahuannya** hanya berkas `resources/chatbot/panduan-nadi.md`. Ubah berkas itu setiap kali fitur Nadi berubah.
  Asisten **tidak** membaca data usaha atau skor siapa pun, dan tidak punya alat yang bisa mengubah data.
- **Kunci API hanya di server.** Browser hanya memanggil `POST /chat` (wajib login, dibatasi 20 pesan per menit, 500 karakter per pesan).
- **Mengaktifkan (paling mudah, gratis): Google Gemini.** Buat kunci di https://aistudio.google.com/apikey, lalu di `.env`:

  ```
  CHATBOT_PROVIDER=gemini
  GEMINI_API_KEY=kunci-anda
  ```

  Jalankan `php artisan config:clear`, lalu muat ulang halaman. Model bawaan `gemini-3.5-flash-lite`, bisa diganti dengan `GEMINI_MODEL`.
  Paket gratis punya batas permintaan per menit dan per hari; cek batas terbaru di situs Google.
- **Alternatif: Claude (berbayar).** `CHATBOT_PROVIDER=anthropic`, `ANTHROPIC_API_KEY` (berawalan `sk-ant-`, dari konsol Anthropic,
  bukan dari langganan chat), model dengan `CHATBOT_MODEL`. Di Railway isi variabel yang sama lalu deploy ulang.
  Tanpa kunci, tombol tetap tampil dan chat menjawab "Asisten belum diaktifkan".
- **Privasi:** pesan pengguna dikirim ke penyedia API. Widget meminta pengguna tidak menulis data pribadi atau kata sandi.
- **Pembatas kode:** aturan di `ChatController::systemPrompt()` (pemanggilan penyedia ada di `app/Services/ChatProvider.php`) melarang mengarang fitur dan nasihat hukum, keuangan, atau medis.
  Model bahasa tetap bisa keliru, karena itu widget mencantumkan "jawabannya bisa keliru".
- **Pengujian:** tes di `tests/Feature/ChatTest.php` memakai `Http::fake` (tidak butuh kunci). Panggilan ke API Gemini/Claude sungguhan
  perlu dicoba sendiri dengan kunci Anda.
