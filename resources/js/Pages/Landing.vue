<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <Head title="Periksa kesehatan usaha">
        <meta name="description" content="Nadi membantu pemilik UMKM dan karyawan memeriksa kesehatan usaha dari enam sisi, lengkap dengan skor dan langkah perbaikan." />
    </Head>
    <div class="lp">
        <header class="lp-wrap lp-nav">
            <a href="/" class="brand"><svg class="logo-mark" width="30" height="30" viewBox="0 0 28 28" aria-hidden="true"><rect width="28" height="28" rx="8"/><path d="M4 15h5l2.5-7 4 13 3-9 1.5 3H24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg> Nadi</a>
            <nav class="lp-links" aria-label="Menu beranda">
                <a href="#faktor">Enam sisi</a>
                <a href="#cara">Cara kerja</a>
                <a href="#tanya">Tanya jawab</a>
                <a href="/masuk" class="btn ghost">Masuk</a>
                <a href="/daftar" class="btn">Daftar</a>
            </nav>
        </header>

        <section class="lp-hero">
            <svg class="lp-pulse" viewBox="0 0 1200 150" preserveAspectRatio="none" aria-hidden="true">
                <path pathLength="1" d="M0 75H560L586 75L612 22L644 128L670 48L690 75H1200" />
            </svg>
            <div class="lp-wrap lp-hero-grid">
                <div>
                    <h1 class="lp-title">Usaha Anda sehat? Cari tahu dari enam sisi.</h1>
                    <p class="lp-lead">Pemilik dan karyawan menjawab pertanyaan pilihan ganda. Nadi mengubahnya menjadi skor, sisi yang paling lemah, dan langkah yang bisa dikerjakan.</p>
                    <div class="lp-cta">
                        <a href="/daftar" class="btn lg">Daftarkan usaha</a>
                        <a href="/masuk" class="btn ghost lg">Sudah punya akun</a>
                    </div>
                    <p class="lp-note">Pemilik menjawab 18 pertanyaan, karyawan 19. Tanpa mengetik.</p>
                </div>

                <div class="lp-specimen" role="img" aria-label="Contoh tampilan hasil: skor 68 dari 100, kondisi cukup">
                    <div class="lp-specimen-head"><span>Contoh tampilan hasil</span><span>bukan data nyata</span></div>
                    <div class="hero-score">
                        <span class="hero-num">68</span>
                        <span class="hero-of">dari 100</span>
                        <span class="hero-status cukup">Kondisi cukup</span>
                    </div>
                    <div class="ruler">
                        <div class="ruler-pin" style="left: 68%"><span class="ruler-flag">68</span></div>
                        <div class="ruler-track"><i class="z1"></i><i class="z2"></i><i class="z3"></i></div>
                        <div class="ruler-scale"><span>Kurang</span><span>Cukup</span><span>Baik</span></div>
                    </div>
                    <div class="bars">
                    <div class="bar-row">
                        <span class="bar-label"><svg class="ficon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.5 0 4.5 2 4.5 4.5"/></svg><span class="name">Nilai Organisasi</span></span>
                        <div class="bar-track"><span class="bar-fill baik" style="width: 84%"></span></div>
                        <div class="bar-num">84</div>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label"><svg class="ficon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2"/><path d="M3 13h18"/></svg><span class="name">Kualitas Tempat Kerja</span></span>
                        <div class="bar-track"><span class="bar-fill cukup" style="width: 71%"></span></div>
                        <div class="bar-num">71</div>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label"><svg class="ficon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17l6-6 4 4 8-9"/><path d="M15 6h6v6"/></svg><span class="name">Kinerja Ekonomi</span></span>
                        <div class="bar-track"><span class="bar-fill cukup" style="width: 52%"></span></div>
                        <div class="bar-num">52</div>
                    </div>
                    <div class="bar-row">
                        <span class="bar-label"><svg class="ficon" width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10l9-6 9 6"/><path d="M5 10v8M10 10v8M14 10v8M19 10v8"/><path d="M3 20h18"/></svg><span class="name">Sumber Daya Institusi</span></span>
                        <div class="bar-track"><span class="bar-fill kurang" style="width: 36%"></span></div>
                        <div class="bar-num">36</div>
                    </div>
                    </div>
                    <div class="insight">
                        <p><strong>Perlu perhatian lebih dulu: Sumber Daya Institusi.</strong> Urus NIB lewat sistem OSS, lalu cari pelatihan UMKM di dinas koperasi setempat.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="faktor" class="lp-section">
            <div class="lp-wrap">
                <div class="lp-head">
                    <h2>Enam sisi yang diperiksa</h2>
                    <p>Setiap pertanyaan dijawab oleh orang yang paling tahu jawabannya, pemilik atau karyawan.</p>
                </div>
                <div class="lp-ledger">
                <div class="lp-row">
                    <span class="icon-chip"><svg class="ficon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.2"/><path d="M3 20c0-3.3 2.7-6 6-6s6 2.7 6 6"/><circle cx="17" cy="9" r="2.5"/><path d="M17 14c2.5 0 4.5 2 4.5 4.5"/></svg></span>
                    <div><h3>Nilai Organisasi</h3><p>Budaya kerja, rasa saling percaya, dan kerja sama tim di dalam usaha.</p></div>
                    <div class="lp-who">Karyawan dan pemilik<span>9 pertanyaan</span></div>
                </div>
                <div class="lp-row">
                    <span class="icon-chip"><svg class="ficon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M5 21V4"/><path d="M5 4h11l-2 4 2 4H5"/></svg></span>
                    <div><h3>Keterlibatan Pemimpin</h3><p>Seberapa aktif pemimpin hadir dalam pekerjaan dan pembinaan karyawan.</p></div>
                    <div class="lp-who">Karyawan<span>6 pertanyaan</span></div>
                </div>
                <div class="lp-row">
                    <span class="icon-chip"><svg class="ficon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 10l9-6 9 6"/><path d="M5 10v8M10 10v8M14 10v8M19 10v8"/><path d="M3 20h18"/></svg></span>
                    <div><h3>Sumber Daya Institusi</h3><p>Legalitas, bantuan pemerintah, kemitraan, pemasaran digital, dan sumber modal.</p></div>
                    <div class="lp-who">Pemilik<span>6 pertanyaan</span></div>
                </div>
                <div class="lp-row">
                    <span class="icon-chip"><svg class="ficon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3l8 3v6c0 4.5-3.2 7.8-8 9-4.8-1.2-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span>
                    <div><h3>Stabilitas Operasional</h3><p>Kelancaran gaji, peralatan, pasokan, permintaan, dan hubungan pelanggan.</p></div>
                    <div class="lp-who">Karyawan dan pemilik<span>5 pertanyaan</span></div>
                </div>
                <div class="lp-row">
                    <span class="icon-chip"><svg class="ficon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a2 2 0 012-2h2a2 2 0 012 2v2"/><path d="M3 13h18"/></svg></span>
                    <div><h3>Kualitas Tempat Kerja</h3><p>Keselamatan, jam kerja, beban kerja, dan kenyamanan lingkungan kerja.</p></div>
                    <div class="lp-who">Karyawan dan pemilik<span>5 pertanyaan</span></div>
                </div>
                <div class="lp-row">
                    <span class="icon-chip"><svg class="ficon" width="22" height="22" viewBox="0 0 24 24" aria-hidden="true"><path d="M3 17l6-6 4 4 8-9"/><path d="M15 6h6v6"/></svg></span>
                    <div><h3>Kinerja Ekonomi</h3><p>Jangkauan pasar, pertumbuhan penjualan, kewajiban, dan arus kas.</p></div>
                    <div class="lp-who">Pemilik<span>4 pertanyaan</span></div>
                </div>
                </div>
            </div>
        </section>

        <section id="cara" class="lp-band">
            <div class="lp-wrap">
                <div class="lp-head">
                    <h2>Dari mendaftar sampai langkah pertama</h2>
                    <p>Tiga langkah, dan hasil sementara sudah tampil begitu ada yang selesai mengisi.</p>
                </div>
                <ol class="lp-steps">
                    <li>
                        <h3>Daftarkan usaha dan tim</h3>
                        <p>Buat akun pemilik, isi data usaha, lalu tambahkan akun untuk setiap karyawan.</p>
                    </li>
                    <li>
                        <h3>Semua menjawab bagiannya</h3>
                        <p>Tiap orang mengisi sekali, hanya pertanyaan yang sesuai perannya.</p>
                    </li>
                    <li>
                        <h3>Baca skor, mulai dari yang terlemah</h3>
                        <p>Lihat skor 0 sampai 100, faktor yang perlu perhatian lebih dulu, langkah konkretnya, dan unduh laporan PDF.</p>
                    </li>
                </ol>
            </div>
        </section>

        <section id="tanya" class="lp-section">
            <div class="lp-wrap">
                <div class="lp-head"><h2>Pertanyaan yang sering muncul</h2></div>
                <div class="lp-faq">
            <details><summary>Berapa lama mengisinya?</summary><p>Pemilik menjawab 18 pertanyaan dan karyawan 19. Semuanya pilihan jawaban, tanpa mengetik, jadi bisa diselesaikan dari ponsel.</p></details>
            <details><summary>Apakah karyawan perlu akun sendiri?</summary><p>Ya. Pemilik membuat akun karyawan dari menu Tim. Karyawan hanya melihat halaman asesmen, tidak melihat hasil usaha.</p></details>
            <details><summary>Apakah pemilik melihat jawaban tiap karyawan?</summary><p>Pemilik melihat rata-rata per pertanyaan dan siapa yang sudah atau belum mengisi, bukan jawaban masing-masing orang. Bila hanya ada satu karyawan, rata-ratanya sama dengan jawaban orang itu.</p></details>
            <details><summary>Bagaimana skor dihitung?</summary><p>Jawaban dirata-rata per pertanyaan, lalu per faktor, lalu menjadi skor 0 sampai 100. Di bawah 50 berarti Kurang, 50 sampai 74 Cukup, dan 75 ke atas Baik.</p></details>
            <details><summary>Bagaimana kalau ada karyawan baru setelah asesmen selesai?</summary><p>Saat Anda menambahkan akun karyawan, asesmen dibuka kembali supaya karyawan itu ikut mengisi. Selama menunggu, hasil ditampilkan sebagai hasil sementara.</p></details>
                </div>
            </div>
        </section>

        <section class="lp-final">
            <div class="lp-wrap lp-final-inner">
                <h2>Lihat kondisi usaha Anda hari ini.</h2>
                <div class="lp-cta">
                    <a href="/daftar" class="btn lg">Daftarkan usaha</a>
                    <a href="/masuk" class="btn ghost lg">Masuk</a>
                </div>
            </div>
        </section>

        <footer class="lp-wrap lp-foot">
            <a href="/" class="brand"><svg class="logo-mark" width="22" height="22" viewBox="0 0 28 28" aria-hidden="true"><rect width="28" height="28" rx="8"/><path d="M4 15h5l2.5-7 4 13 3-9 1.5 3H24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg> Nadi</a>
            Alat periksa kesehatan usaha untuk UMKM.
        </footer>
    </div>
</template>
