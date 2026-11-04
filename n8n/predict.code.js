// Prediksi kesehatan organisasi UMKM (aturan dari modul trigger node)
// Data dari node Webhook ada di .body, bukan langsung di .json
const data = $input.first().json.body ?? {};

const factors = ['sumber_daya', 'kepemimpinan', 'lingkungan_kerja',
                 'nilai_organisasi', 'stabilitas', 'kinerja'];

// 1. Validasi input
const errors = [];

if (!/^UMKM\d{3}$/.test(String(data.id_umkm ?? ''))) {
  errors.push('id_umkm harus berformat UMKMXXX (contoh: UMKM001)');
}

for (const f of factors) {
  const raw = data[f];
  const v = Number(raw);
  // Number('') bernilai 0 dan Number(null) bernilai 0, jadi kosong dicek terpisah
  if (raw === undefined || raw === null || raw === '' || !Number.isInteger(v) || v < 1 || v > 5) {
    errors.push(`${f} harus bilangan bulat antara 1-5`);
  }
}

if (errors.length > 0) {
  return [{ json: { success: false, errors } }];
}

// 2. Hitung total skor. Number() penting: formulir sering mengirim "3" sebagai teks,
//    dan 0 + "3" menjadi "03", bukan 3.
const detail = {};
let totalSkor = 0;
for (const f of factors) {
  detail[f] = Number(data[f]);
  totalSkor += detail[f];
}

// 3. Tentukan status
let status, label, rekomendasi, warna;
if (totalSkor >= 25) {
  status = 'SANGAT_SEHAT';
  label = 'Best Practice';
  rekomendasi = 'Pertahankan kinerja! Jadikan UMKM ini sebagai role model.';
  warna = '#10b981';
} else if (totalSkor >= 19) {
  status = 'SEHAT';
  label = 'Perlu Perhatian';
  rekomendasi = 'Kinerja sudah baik. Tingkatkan faktor yang masih di bawah rata-rata.';
  warna = '#f59e0b';
} else if (totalSkor >= 13) {
  status = 'CUKUP_SEHAT';
  label = 'Perlu Intervensi';
  rekomendasi = 'Perlu perbaikan signifikan pada 1-2 faktor kesehatan organisasi.';
  warna = '#ef4444';
} else {
  status = 'KURANG_SEHAT';
  label = 'Prioritas Intervensi';
  rekomendasi = 'Prioritas intervensi! Segera konsultasi dengan pendamping UMKM.';
  warna = '#b91c1c';
}

return [{
  json: {
    success: true,
    data: {
      id_umkm: data.id_umkm,
      total_skor: totalSkor,
      status,
      label,
      rekomendasi,
      warna,
      detail_per_faktor: detail,
    },
  },
}];
