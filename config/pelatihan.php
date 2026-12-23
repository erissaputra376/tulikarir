<?php

// CONTOH data pelatihan — ganti dengan data dari database.
// Slug halaman = Str::slug(judul), sama dengan id yang dipakai untuk menandai pendaftaran di browser.
return [
    'kursus' => [
        ['judul' => 'UI/UX & Visual Design Dasar hingga Menengah', 'penyelenggara' => 'Kelas Tuli Kreatif', 'kategori' => 'desain', 'level' => 'Pemula',
         'bnsp' => true, 'rating' => 4.9, 'modul' => 12, 'durasi' => '6 minggu', 'foto' => '1561070791-2526d30994b5', 'progres' => null,
         'deskripsi' => 'Kuasai prinsip desain antarmuka web dan mobile dengan Figma, langsung dari mentor Tuli.',
         'fitur' => ['100% video BISINDO + subtitle', 'Tugas portofolio nyata']],
        ['judul' => 'Data Entry & Otomasi Microsoft Excel', 'penyelenggara' => 'Disnaker Kota Bandung', 'kategori' => 'administrasi', 'level' => 'Pemula',
         'bnsp' => true, 'rating' => 4.8, 'modul' => 8, 'durasi' => '4 minggu', 'foto' => '1460925895917-afdab827c52f', 'progres' => null,
         'deskripsi' => 'Belajar mengelola data, rumus, dan laporan otomatis dengan Excel untuk pekerjaan kantor.',
         'fitur' => ['Mentor Tuli di setiap sesi', 'Latihan soal & studi kasus']],
        ['judul' => 'Video Editing & Animasi Motion dengan CapCut', 'penyelenggara' => 'Studio Visual Nusa', 'kategori' => 'desain', 'level' => 'Menengah',
         'bnsp' => false, 'rating' => 4.8, 'modul' => 10, 'durasi' => '5 minggu', 'foto' => '1551434678-e076c223a692', 'progres' => 40,
         'deskripsi' => 'Produksi konten video untuk media sosial lengkap dengan teks dan subtitle yang rapi.',
         'fitur' => ['Tutorial visual langkah demi langkah', 'Kurasi karya oleh praktisi']],
        ['judul' => 'Administrasi Perkantoran & Manajemen Arsip Digital', 'penyelenggara' => 'Akademi Inklusi Digital', 'kategori' => 'administrasi', 'level' => 'Pemula',
         'bnsp' => true, 'rating' => 4.7, 'modul' => 9, 'durasi' => '4 minggu', 'foto' => '1586281380349-632531db7ed4', 'progres' => null,
         'deskripsi' => 'Standar surat-menyurat, pengarsipan digital, dan etika kerja kantor yang inklusif.',
         'fitur' => ['Modul cetak & digital', 'Simulasi kerja kantor']],
        ['judul' => 'Pemrograman Web Dasar: HTML, CSS & JavaScript', 'penyelenggara' => 'Akademi Inklusi Digital', 'kategori' => 'teknologi', 'level' => 'Pemula',
         'bnsp' => false, 'rating' => 4.9, 'modul' => 14, 'durasi' => '8 minggu', 'foto' => '1531482615713-2afd69097998', 'progres' => null,
         'deskripsi' => 'Bangun website pertamamu dari nol dengan penjelasan kode yang visual dan bertahap.',
         'fitur' => ['Code review via chat', 'Proyek akhir untuk portofolio']],
        ['judul' => 'Literasi Komunikasi Tertulis di Tempat Kerja', 'penyelenggara' => 'Gerkatin Pusat', 'kategori' => 'bahasa', 'level' => 'Pemula',
         'bnsp' => false, 'rating' => 4.6, 'modul' => 6, 'durasi' => '3 minggu', 'foto' => '1600880292203-757bb62b4baf', 'progres' => null,
         'deskripsi' => 'Menulis email, laporan, dan pesan kerja yang jelas dan profesional.',
         'fitur' => ['Kamus istilah kerja', 'Latihan email & chat kantor']],
    ],
];
