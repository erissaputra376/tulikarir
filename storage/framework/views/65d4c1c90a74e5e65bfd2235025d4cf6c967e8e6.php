<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TuliKarir | Layanan Pencari Kerja untuk Penyandang Tuli</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo $__env->make('shared.ikon-data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-white font-sans text-slate-600 antialiased">

<?php
    $navLinks = [
        ['label' => 'Beranda', 'href' => '#beranda'],
        ['label' => 'Tentang', 'href' => '#tentang'],
        ['label' => 'Layanan', 'href' => '#layanan'],
        ['label' => 'Cara Kerja', 'href' => '#cara-kerja'],
        ['label' => 'Lowongan', 'href' => '#lowongan'],
        ['label' => 'Kontak', 'href' => '#kontak'],
    ];

    $layanan = [
        ['title' => 'Pencarian Kerja', 'desc' => 'Temukan lowongan yang sesuai dengan keahlian dan minat Anda.', 'color' => 'bg-gradient-to-br from-teal-400 to-teal-600 text-white shadow-md',
         'icon' => 'cari'],
        ['title' => 'Rekomendasi AI', 'desc' => 'Lowongan disarankan sesuai profil dan CV Anda.', 'color' => 'bg-gradient-to-br from-blue-400 to-blue-600 text-white shadow-md',
         'icon' => 'kilau'],
        ['title' => 'Pelatihan Skill', 'desc' => 'Kelas keterampilan bersertifikat dengan video BISINDO dan subtitle.', 'color' => 'bg-gradient-to-br from-emerald-400 to-emerald-600 text-white shadow-md',
         'icon' => 'pelatihan'],
        ['title' => 'Konsultasi Karier', 'desc' => 'Tanya soal CV, wawancara, atau arah karier lewat chat.', 'color' => 'bg-gradient-to-br from-violet-400 to-violet-600 text-white shadow-md',
         'icon' => 'obrolan'],
        ['title' => 'Perusahaan Mitra', 'desc' => 'Lowongan datang dari perusahaan yang sudah kami verifikasi.', 'color' => 'bg-gradient-to-br from-amber-400 to-amber-600 text-white shadow-md',
         'icon' => 'perusahaan'],
    ];

    $langkah = [
        ['title' => 'Buat Akun', 'desc' => 'Daftar gratis, hanya butuh beberapa menit.',
         'icon' => 'tambah-orang'],
        ['title' => 'Lengkapi Profil', 'desc' => 'Isi data diri dan unggah CV Anda.',
         'icon' => 'lamaran'],
        ['title' => 'Analisis AI', 'desc' => 'Sistem membaca keahlian dan preferensi Anda.',
         'icon' => 'robot'],
        ['title' => 'Dapat Rekomendasi', 'desc' => 'Lihat lowongan yang paling sesuai.',
         'icon' => 'centang'],
        ['title' => 'Lamar Pekerjaan', 'desc' => 'Kirim lamaran langsung dari TuliKarir.',
         'icon' => 'kirim'],
    ];

    $lowongan = [
        ['posisi' => 'UI/UX Designer', 'perusahaan' => 'PT Kreasi Digital', 'lokasi' => 'Jakarta', 'tipe' => 'Full Time', 'gaji' => 'Rp 6 – 9 jt',
         'warna' => 'from-pink-500 to-rose-600',
         'icon' => 'kuas'],
        ['posisi' => 'Data Analyst Specialist', 'perusahaan' => 'PT Data Nusantara', 'lokasi' => 'Bandung', 'tipe' => 'Full Time', 'gaji' => 'Rp 7 – 10 jt',
         'warna' => 'from-blue-500 to-indigo-600',
         'icon' => 'laporan'],
        ['posisi' => 'Digital Marketing Specialist', 'perusahaan' => 'CV Maju Bersama', 'lokasi' => 'Surabaya', 'tipe' => 'Hybrid', 'gaji' => 'Rp 5 – 8 jt',
         'warna' => 'from-amber-400 to-orange-500',
         'icon' => 'tren'],
        ['posisi' => 'Backend Developer', 'perusahaan' => 'PT Teknologi Andal', 'lokasi' => 'Remote', 'tipe' => 'Remote', 'gaji' => 'Rp 9 – 14 jt',
         'warna' => 'from-teal-500 to-emerald-600',
         'icon' => 'kode'],
    ];

    // ID foto Unsplash bertema Tuli / bahasa isyarat & dunia kerja
    $heroSlides = [
        '1787647562374-97652f245581',
        '1758599543122-fc551c9b4b1c',
        '1522071820081-009f0129c71c',
        '1517568730816-501aae259c65',
        '1737567425973-bf7b6369d08a',
    ];

    $sosmed = [
        'Instagram' => 'M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.66 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85C2.38 3.92 3.9 2.38 7.15 2.23 8.42 2.17 8.8 2.16 12 2.16ZM12 0C8.74 0 8.33.01 7.05.07 2.7.27.27 2.69.07 7.05.01 8.33 0 8.74 0 12s.01 3.67.07 4.95c.2 4.36 2.62 6.78 6.98 6.98C8.33 23.99 8.74 24 12 24s3.67-.01 4.95-.07c4.35-.2 6.78-2.62 6.98-6.98.06-1.28.07-1.69.07-4.95s-.01-3.67-.07-4.95c-.2-4.35-2.62-6.78-6.98-6.98C15.67.01 15.26 0 12 0Zm0 5.84a6.16 6.16 0 1 0 0 12.32 6.16 6.16 0 0 0 0-12.32ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.4-11.85a1.44 1.44 0 1 0 0 2.88 1.44 1.44 0 0 0 0-2.88Z',
        'Facebook' => 'M9 8H6v4h3v12h5V12h3.64L18 8h-4V6.33C14 5.38 14.19 5 15.11 5H18V0h-3.81C10.6 0 9 1.58 9 4.61V8Z',
        'LinkedIn' => 'M4.98 3.5C4.98 4.88 3.87 6 2.5 6S.02 4.88.02 3.5 1.13 1 2.5 1s2.48 1.12 2.48 2.5ZM5 8H0v16h5V8Zm7.98 0H8.01v16h4.97v-8.4c0-4.67 6.03-5.05 6.03 0V24H24V13.87c0-7.88-8.92-7.6-11.02-3.72V8Z',
        'X' => 'M18.9 1.15h3.68l-8.04 9.19L24 22.85h-7.4l-5.8-7.58-6.64 7.58H.48l8.6-9.83L0 1.15h7.59l5.24 6.93 6.07-6.93Zm-1.29 19.5h2.04L6.48 3.24H4.3l13.31 17.41Z',
    ];
?>


<header class="sticky top-0 z-50 border-b border-slate-100 bg-white/90 backdrop-blur">
    <nav class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <a href="#beranda" class="flex items-center">
            <img src="<?php echo e(asset('images/logo-tulikarir.png')); ?>" alt="TuliKarir" class="h-11 w-auto">
        </a>

        <ul class="hidden items-center gap-8 text-sm font-medium text-slate-600 lg:flex">
            <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e($link['href']); ?>" class="transition hover:text-teal-600"><?php echo e($link['label']); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="<?php echo e(route('masuk')); ?>" class="rounded-lg px-4 py-2 text-sm font-semibold text-navy-900 transition hover:bg-slate-100">Masuk</a>
            <a href="<?php echo e(route('daftar')); ?>" class="rounded-lg bg-navy-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-navy-800">Daftar</a>
        </div>

        <button id="menu-btn" class="rounded-lg p-2 text-navy-900 lg:hidden" aria-label="Buka menu">
            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'menu','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'menu','class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
        </button>
    </nav>

    <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-4 pb-4 lg:hidden">
        <ul class="space-y-1 pt-2 text-sm font-medium">
            <?php $__currentLoopData = $navLinks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <li><a href="<?php echo e($link['href']); ?>" class="block rounded-lg px-3 py-2 hover:bg-slate-50"><?php echo e($link['label']); ?></a></li>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </ul>
        <div class="mt-3 grid grid-cols-2 gap-2">
            <a href="<?php echo e(route('masuk')); ?>" class="rounded-lg border border-slate-200 py-2 text-center text-sm font-semibold text-navy-900">Masuk</a>
            <a href="<?php echo e(route('daftar')); ?>" class="rounded-lg bg-navy-900 py-2 text-center text-sm font-semibold text-white">Daftar</a>
        </div>
    </div>
</header>

<main>
    
    <section id="beranda" class="relative isolate overflow-hidden bg-white">
        
        <div class="absolute inset-0 -z-10" aria-hidden="true">
            <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <img src="https://images.unsplash.com/photo-<?php echo e($slide); ?>?auto=format&fit=crop&w=1920&q=80" alt=""
                     class="hero-slide absolute inset-0 h-full w-full object-cover transition-all duration-[1500ms] ease-in-out <?php echo e($loop->first ? 'scale-100 opacity-100' : 'scale-105 opacity-0'); ?>"
                     <?php if (! ($loop->first)): ?> loading="lazy" <?php endif; ?>>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            
            <div class="absolute inset-0 bg-gradient-to-r from-white via-white/85 to-teal-50/40"></div>
            <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-white to-transparent"></div>
        </div>

        <div class="mx-auto flex min-h-[calc(100vh-4rem)] max-w-7xl flex-col justify-center px-4 py-20 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-100/90 px-3 py-1 text-xs font-bold tracking-wider text-teal-600 backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-teal-500"></span> TuliKarir · RAMAH TULI
                </span>
                <h1 class="mt-5 text-4xl font-extrabold leading-[1.1] tracking-tight text-navy-900 sm:text-5xl lg:text-6xl">
                    Cari kerja di perusahaan yang <span class="text-teal-500">siap bekerja bersama</span> teman Tuli
                </h1>
                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-700 sm:text-lg">
                    TuliKarir membantu teman Tuli mencari pekerjaan. Lowongan yang tampil berasal dari perusahaan yang sudah diverifikasi, dan semua informasinya disajikan lewat tulisan, gambar, serta panduan BISINDO.
                </p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="#lowongan" class="inline-flex items-center gap-2 rounded-lg bg-navy-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-navy-900/20 transition hover:bg-navy-800">
                        Cari Lowongan
                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'panah-kanan','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'panah-kanan','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    </a>
                    <a href="#cara-kerja" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-navy-900 transition hover:border-teal-500 hover:text-teal-600">
                        Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>

            <div class="mt-14 flex flex-wrap items-center justify-between gap-6">
                <div class="flex flex-wrap gap-3">
                    <?php $__currentLoopData = [['Perusahaan sudah diverifikasi', 'centang'], ['Lowongan sesuai keahlianmu', 'kilau']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$teks, $ikon]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center gap-3 rounded-xl bg-white/80 px-4 py-3 shadow-md backdrop-blur">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-teal-100 text-teal-600">
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => $ikon,'class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ikon),'class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            </span>
                            <p class="text-sm font-semibold text-navy-900"><?php echo e($teks); ?></p>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="flex gap-2" role="tablist" aria-label="Pilih gambar">
                    <?php $__currentLoopData = $heroSlides; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slide): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <button type="button" class="hero-dot h-2.5 rounded-full transition-all <?php echo e($loop->first ? 'w-8 bg-navy-900' : 'w-2.5 bg-navy-900/30'); ?>"
                                data-index="<?php echo e($loop->index); ?>" aria-label="Gambar <?php echo e($loop->iteration); ?>"></button>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>

    
    <section id="tentang" class="py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-4 sm:px-6 lg:grid-cols-2 lg:px-8">
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-teal-600">Tentang TuliKarir</p>
                <h2 class="mt-2 text-3xl font-extrabold leading-tight text-navy-900 sm:text-4xl">Menghubungkan pencari kerja Tuli dengan perusahaan yang siap menerima</h2>
                <p class="mt-5 leading-relaxed">
                    TuliKarir dibuat untuk memudahkan orang Tuli mencari pekerjaan. Kami menghubungkan pencari kerja dengan perusahaan yang bersedia menyediakan juru bahasa isyarat, instruksi tertulis, dan akomodasi lain yang dibutuhkan.
                </p>
                <p class="mt-4 leading-relaxed">
                    Sistem kami mencocokkan keahlian dan cara berkomunikasi pencari kerja dengan lowongan yang tersedia, lalu menjelaskan kenapa sebuah lowongan disarankan.
                </p>
                <div class="mt-8 flex gap-10">
                    <div>
                        <p class="text-3xl font-extrabold text-navy-900">1.250<span class="text-aksen-500">+</span></p>
                        <p class="text-sm">Pencari Kerja</p>
                    </div>
                    <div>
                        <p class="text-3xl font-extrabold text-navy-900">85<span class="text-aksen-500">+</span></p>
                        <p class="text-sm">Perusahaan Mitra</p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-100 bg-surface p-8 shadow-sm">
                <p class="text-xs font-bold uppercase tracking-widest text-teal-600">Visi Kami</p>
                <h3 class="mt-2 text-xl font-bold text-navy-900">Kesempatan kerja yang sama</h3>
                <p class="mt-3 text-sm leading-relaxed">
                    Menghubungkan pencari kerja Tuli dengan perusahaan yang siap bekerja bersama mereka.
                </p>
                <div class="mt-6 flex items-center gap-3 rounded-xl bg-white p-4 shadow-sm">
                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-navy-900 text-white">
                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'perisai','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'perisai','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                    </span>
                    <p class="text-sm font-semibold text-navy-900">Perusahaan mitra diverifikasi sebelum membuka lowongan</p>
                </div>
            </div>
        </div>
    </section>

    
    <section id="layanan" class="bg-surface py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-teal-600">Layanan</p>
                <h2 class="mt-2 text-3xl font-extrabold leading-tight text-navy-900 sm:text-4xl">Lima hal yang bisa Anda lakukan di TuliKarir</h2>
                <p class="mt-3">Mencari lowongan, belajar keterampilan, dan bertanya soal karier, semuanya dari satu akun.</p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-5">
                <?php $__currentLoopData = $layanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="group rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <span class="grid h-12 w-12 place-items-center rounded-xl <?php echo e($item['color']); ?>">
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => $item['icon'],'tebal' => '1.8','class' => 'h-6 w-6']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($item['icon']),'tebal' => '1.8','class' => 'h-6 w-6']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                        </span>
                        <h3 class="mt-5 font-bold text-navy-900"><?php echo e($item['title']); ?></h3>
                        <p class="mt-2 text-sm leading-relaxed"><?php echo e($item['desc']); ?></p>
                        <a href="#" class="mt-4 inline-flex items-center gap-1 text-sm font-semibold text-teal-600 group-hover:gap-2 transition-all">
                            Selengkapnya <span aria-hidden="true">→</span>
                        </a>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section id="cara-kerja" class="py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-bold uppercase tracking-widest text-teal-600">Cara Kerja</p>
                <h2 class="mt-2 text-3xl font-extrabold leading-tight text-navy-900 sm:text-4xl">Dari membuat akun sampai mengirim lamaran</h2>
                <p class="mt-3">Lima langkah, dan Anda bisa berhenti kapan saja untuk melanjutkan nanti.</p>
            </div>

            <ol class="relative mt-14 grid gap-10 sm:grid-cols-2 lg:grid-cols-5">
                <div class="absolute left-[10%] right-[10%] top-10 hidden h-0.5 bg-gradient-to-r from-teal-100 via-teal-500 to-navy-900 lg:block" aria-hidden="true"></div>
                <?php $__currentLoopData = $langkah; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="relative text-center">
                        <div class="mx-auto grid h-20 w-20 place-items-center rounded-full border-4 border-white shadow-md
                                    <?php echo e($loop->last ? 'bg-navy-900 text-white' : 'bg-gradient-to-br from-teal-400 to-teal-600 text-white shadow-md'); ?>">
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => $step['icon'],'tebal' => '1.8','class' => 'h-8 w-8']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($step['icon']),'tebal' => '1.8','class' => 'h-8 w-8']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                        </div>
                        <p class="mt-4 text-xs font-bold text-teal-600">LANGKAH <?php echo e($i + 1); ?></p>
                        <h3 class="mt-1 font-bold text-navy-900"><?php echo e($step['title']); ?></h3>
                        <p class="mt-1 text-sm"><?php echo e($step['desc']); ?></p>
                    </li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ol>
        </div>
    </section>

    
    <section id="lowongan" class="bg-surface py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="text-xs font-bold uppercase tracking-widest text-teal-600">Lowongan</p>
                    <h2 class="mt-2 text-3xl font-extrabold leading-tight text-navy-900 sm:text-4xl">Lowongan terbaru</h2>
                    <p class="mt-3">Semua dari perusahaan yang sudah kami verifikasi.</p>
                </div>
                <a href="#" class="rounded-lg border border-navy-900 px-5 py-2.5 text-sm font-semibold text-navy-900 transition hover:bg-navy-900 hover:text-white">
                    Lihat Semua
                </a>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <?php $__currentLoopData = $lowongan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $job): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="flex flex-col rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                        <div class="flex items-center gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-gradient-to-br <?php echo e($job['warna']); ?> text-white shadow-md">
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => $job['icon'],'class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($job['icon']),'class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            </span>
                            <div class="min-w-0">
                                <h3 class="truncate font-bold text-navy-900"><?php echo e($job['posisi']); ?></h3>
                                <p class="truncate text-xs"><?php echo e($job['perusahaan']); ?></p>
                            </div>
                        </div>
                        <div class="mt-5 flex flex-wrap gap-2 text-xs font-medium">
                            <span class="rounded-full bg-teal-50 px-3 py-1 text-teal-600"><?php echo e($job['tipe']); ?></span>
                            <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-600"><?php echo e($job['lokasi']); ?></span>
                        </div>
                        <p class="mt-4 text-sm font-semibold text-navy-900"><?php echo e($job['gaji']); ?> <span class="font-normal text-slate-500">/ bulan</span></p>
                        <a href="#" class="mt-6 rounded-lg bg-navy-900 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-teal-600">
                            Lamar Sekarang
                        </a>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    
    <section class="py-20">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-navy-900 px-8 py-12 sm:px-12">
                <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-teal-500/20 blur-2xl" aria-hidden="true"></div>
                <div class="relative flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                    <div>
                        <h2 class="text-2xl font-extrabold text-white sm:text-3xl">Mulai cari kerja hari ini</h2>
                        <p class="mt-2 text-slate-300">Buat akun gratis, lengkapi profil, lalu lihat lowongan yang cocok untuk Anda.</p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <a href="<?php echo e(route('daftar')); ?>" class="rounded-lg bg-aksen-500 px-6 py-3 text-sm font-bold text-navy-900 shadow-lg shadow-aksen-500/20 transition hover:bg-aksen-400">Daftar Sekarang</a>
                        <a href="#lowongan" class="rounded-lg border border-white/30 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">Lihat Lowongan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>


<footer id="kontak" class="bg-navy-950 text-slate-400">
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-4 lg:px-8">
        <div>
            <a href="#beranda" class="inline-block">
                <img src="<?php echo e(asset('images/logo-tulikarir.png')); ?>" alt="TuliKarir" class="h-14 w-auto rounded-xl bg-white px-3 py-1.5">
            </a>
            <p class="mt-4 text-sm leading-relaxed">Sistem layanan pencari kerja untuk orang Tuli.</p>
        </div>
        <div>
            <h4 class="font-semibold text-white">Navigasi</h4>
            <ul class="mt-4 space-y-2 text-sm">
                <?php $__currentLoopData = array_slice($navLinks, 0, 5); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><a href="<?php echo e($link['href']); ?>" class="hover:text-teal-500"><?php echo e($link['label']); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold text-white">Bantuan</h4>
            <ul class="mt-4 space-y-2 text-sm">
                <li><a href="#" class="hover:text-teal-500">FAQ</a></li>
                <li><a href="#" class="hover:text-teal-500">Kebijakan Privasi</a></li>
                <li><a href="#" class="hover:text-teal-500">Syarat & Ketentuan</a></li>
            </ul>
        </div>
        <div>
            <h4 class="font-semibold text-white">Kontak</h4>
            <ul class="mt-4 space-y-2 text-sm">
                <li>info@tunaker.id</li>
                <li>+62 812-0000-0000</li>
            </ul>
            <div class="mt-4 flex gap-2">
                <?php $__currentLoopData = $sosmed; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $nama => $path): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="#" aria-label="<?php echo e($nama); ?>" class="grid h-9 w-9 place-items-center rounded-lg bg-white/5 text-slate-300 transition hover:bg-teal-500 hover:text-white">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="<?php echo e($path); ?>"/></svg>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10 py-6 text-center text-xs">
        &copy; <?php echo e(date('Y')); ?> TuliKarir. Semua hak dilindungi.
    </div>
</footer>

<script>
    document.getElementById('menu-btn').addEventListener('click', () => {
        document.getElementById('mobile-menu').classList.toggle('hidden');
    });

    // Slider gambar hero
    (() => {
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');
        let current = 0;
        let timer;

        const show = (index) => {
            slides[current].classList.replace('opacity-100', 'opacity-0');
            slides[current].classList.replace('scale-100', 'scale-105');
            dots[current].classList.replace('w-8', 'w-2.5');
            dots[current].classList.replace('bg-navy-900', 'bg-navy-900/30');

            current = index;

            slides[current].classList.replace('opacity-0', 'opacity-100');
            slides[current].classList.replace('scale-105', 'scale-100');
            dots[current].classList.replace('w-2.5', 'w-8');
            dots[current].classList.replace('bg-navy-900/30', 'bg-navy-900');
        };

        const start = () => {
            clearInterval(timer);
            timer = setInterval(() => show((current + 1) % slides.length), 5000);
        };

        dots.forEach((dot) => dot.addEventListener('click', () => {
            show(Number(dot.dataset.index));
            start();
        }));

        start();
    })();
</script>
</body>
</html>
<?php /**PATH C:\Users\ryzzx\OneDrive\Pictures\Documents\tunaker-php80\resources\views/pelamar/landing.blade.php ENDPATH**/ ?>