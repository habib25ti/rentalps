<?php

return [
    // Nama usaha (navbar, nota, pesan WhatsApp)
    'nama_usaha' => env('PSONE_NAMA', 'Ronda Game House'),

    // Informasi publik (landing page, kontak, footer)
    'wa_kasir' => env('PSONE_WA_KASIR', '+6281378653084'),
    'alamat' => env('PSONE_ALAMAT', 'Jl. Yos Sudarso No.149, Meranti Pandak, Rumbai, Pekanbaru City, Riau 28154, Indonesia'),
    'instagram' => env('PSONE_INSTAGRAM', 'https://www.instagram.com/rondagamehouse/?hl=en'),

    // Jam operasional sebenarnya (untuk tampilan publik).
    // Mesin booking saat ini memakai rentang hari yang sama (08.00 - 24.00),
    // jadi booking online dibatasi sampai tengah malam.
    'jam_buka_label' => env('PSONE_JAM_BUKA_LABEL', '08.00'),
    'jam_tutup_label' => env('PSONE_JAM_TUTUP_LABEL', '04.00'),
    'jam_tutup_hari_berikutnya' => true,

    // Jam operasional untuk mesin booking (jam bulat, 0-24).
    // Jam tutup 24 = booking online sampai 24.00; sesi setelah tengah malam
    // ditangani kasir secara langsung.
    'jam_buka' => (int) env('PSONE_JAM_BUKA', 8),
    'jam_tutup' => (int) env('PSONE_JAM_TUTUP', 24),

    // Durasi main maksimal untuk paket Reguler (jam)
    'maks_durasi_jam' => (int) env('PSONE_MAKS_DURASI', 8),

    // Paket Hemat: sekian jam dengan diskon sekian persen (dibulatkan ke ribuan)
    'paket_hemat_jam' => (int) env('PSONE_PAKET_JAM', 3),
    'paket_hemat_diskon' => (int) env('PSONE_PAKET_DISKON', 15),

    // Billing: kelebihan waktu sampai sekian menit tidak ditagih (toleransi pembulatan)
    'toleransi_menit' => (int) env('PSONE_TOLERANSI_MENIT', 10),

    // Peringatan "layar biru": dimulai saat sisa waktu tinggal sekian menit
    'peringatan_menit' => (int) env('PSONE_PERINGATAN_MENIT', 5),
];
