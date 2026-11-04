<?php

// [kode, faktor, peran, teks]  -- peran: o = owner, e = employee, b = both
// Faktor: 1 Nilai Organisasi, 2 Keterlibatan Pemimpin, 3 Sumber Daya Institusi,
//         4 Stabilitas Operasional, 5 Kualitas Tempat Kerja, 6 Kinerja Ekonomi
return [
    ['OH1', 3, 'o', 'Apakah usaha Anda memiliki Nomor Induk Berusaha (NIB)?'],
    ['OH2', 3, 'o', 'Apakah Anda pernah menerima bantuan pendanaan dari pemerintah?'],
    ['OH3', 3, 'o', 'Apakah Anda pernah mengikuti kegiatan pemerintah (pelatihan, workshop, pameran)?'],
    ['OH4', 3, 'o', 'Apakah Anda bekerja sama dengan pedagang atau usaha lain untuk mengembangkan bisnis?'],
    ['OH5', 3, 'o', 'Apakah Anda menggunakan pemasaran digital (media sosial, web, iklan) untuk promosi?'],
    ['OH6', 3, 'o', 'Apa sumber modal utama keuangan usaha Anda?'],

    ['OH7', 2, 'e', 'Apakah pemimpin mengenal karyawan secara personal?'],
    ['OH8', 2, 'e', 'Apakah pemimpin menjadi panutan bagi karyawan?'],
    ['OH9', 2, 'e', 'Apakah pemimpin terbuka dalam menerapkan ide atau saran dari karyawan?'],
    ['OH10', 2, 'e', 'Apakah pemimpin Anda terlibat langsung dalam pekerjaan sehari-hari?'],
    ['OH11', 2, 'e', 'Apakah pemimpin Anda aktif berpartisipasi dalam melatih karyawan baru?'],
    ['OH12', 2, 'e', 'Apakah pemimpin memperlakukan karyawan dengan adil saat memberi sanksi atau penghargaan?'],

    ['OH13', 5, 'e', 'Apakah tempat kerja bebas dari kecelakaan kerja?'],
    ['OH14', 5, 'e', 'Apakah karyawan puas dengan jam kerja yang ditetapkan perusahaan?'],
    ['OH15', 5, 'e', 'Apakah beban kerja karyawan dapat dikelola dengan baik?'],
    ['OH16', 5, 'e', 'Apakah kondisi fisik tempat kerja (suara, cahaya, suhu) terasa nyaman?'],
    ['OH17', 5, 'o', 'Apakah sebagian besar karyawan bertanggung jawab dan jarang absen tanpa alasan?'],

    ['OH18', 1, 'e', 'Apakah karyawan merasa bebas mendiskusikan kesulitan kerja dengan pemimpin atau rekan?'],
    ['OH19', 1, 'e', 'Apakah suasana di tempat kerja terasa positif dan mendukung?'],
    ['OH20', 1, 'o', 'Apakah semangat kerja karyawan secara umum tinggi?'],
    ['OH21', 1, 'o', 'Apakah karyawan saling membantu saat dibutuhkan?'],
    ['OH22', 1, 'e', 'Apakah tingkat kepercayaan antar karyawan sangat kuat?'],
    ['OH23', 1, 'e', 'Apakah kerjasama tim berjalan efektif?'],
    ['OH24', 1, 'b', 'Apakah karyawan saling menghormati satu sama lain?'],
    ['OH25', 1, 'b', 'Apakah karyawan memandang pekerjaan mereka sebagai bentuk pengabdian atau ibadah?'],
    ['OH26', 1, 'e', 'Apakah modal kerja mencukupi untuk operasional harian?'],

    ['OH27', 4, 'e', 'Apakah perusahaan mampu membayar gaji karyawan tepat waktu?'],
    ['OH28', 4, 'e', 'Apakah peralatan atau mesin dalam kondisi baik dan berfungsi optimal?'],
    ['OH29', 4, 'o', 'Apakah rantai pasok usaha berjalan lancar tanpa gangguan berarti?'],
    ['OH30', 4, 'o', 'Apakah permintaan produk atau jasa dapat diprediksi dengan baik?'],
    ['OH31', 4, 'o', 'Apakah kualitas hubungan jangka panjang dengan pelanggan sudah baik?'],

    ['OH32', 6, 'o', 'Apakah kemampuan usaha menjangkau pasar atau pelanggan baru sudah sangat baik?'],
    ['OH33', 6, 'o', 'Apakah pertumbuhan penjualan dalam setahun terakhir sangat memuaskan?'],
    ['OH34', 6, 'o', 'Apakah kewajiban usaha (pinjaman atau hutang) sangat terkendali?'],
    ['OH35', 6, 'o', 'Apakah kondisi arus kas usaha sangat sehat dan stabil?'],
];
