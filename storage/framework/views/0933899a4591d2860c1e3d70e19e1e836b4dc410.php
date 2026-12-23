<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | TuliKarir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <?php echo $__env->make('shared.ikon-data', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="bg-surface font-sans text-slate-600 antialiased">

<?php
    $input = 'w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-navy-900 placeholder:text-slate-400 transition focus:border-teal-500 focus:outline-none focus:ring-4 focus:ring-teal-500/15';

    // 'video' diisi URL video panduan BISINDO (mp4)
    $panelKiri = [
        'manual' => ['foto' => '1758600432914-2b5f4483c7b8', 'video' => null, 'badge' => 'Platform Kerja Ramah Tuli',
                     'judul' => 'Membuka Gerbang Karier Inklusif Bersama TuliKarir',
                     'teks' => 'Masuk untuk melihat lowongan yang cocok, memantau lamaran, dan terhubung dengan perusahaan ramah disabilitas.'],
        'rfid' => ['foto' => '1710988238169-12c5c2474652', 'video' => null, 'badge' => 'Masuk Cepat Tanpa Mengetik',
                   'judul' => 'Gerbang Menuju Peluang Karier Inklusif & Mandiri',
                   'teks' => 'Cukup tempelkan kartu TuliKarir atau Smart ID ke alat pembaca. Semua tanda ditampilkan secara visual.'],
    ];

    $fiturRfid = [
        ['⚡', 'Smart Tap Otomatis', 'Tempel kartu, langsung masuk dalam hitungan detik.'],
        ['🤟', 'Panduan Video BISINDO', 'Setiap langkah dijelaskan dengan bahasa isyarat.'],
        ['🛡️', 'Aman & Terverifikasi', 'Kartu terhubung ke akun yang sudah diverifikasi.'],
    ];
?>

<div class="flex min-h-screen">
    
    <aside class="sticky top-0 hidden h-screen w-[42%] max-w-xl flex-col overflow-hidden bg-navy-950 p-10 text-white lg:flex">
        <?php $__currentLoopData = $panelKiri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode => $panel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <img src="https://images.unsplash.com/photo-<?php echo e($panel['foto']); ?>?auto=format&fit=crop&w=1200&q=80" alt=""
                 class="side-photo absolute inset-0 h-full w-full object-cover transition-all duration-1000 ease-out <?php echo e($loop->first ? 'scale-100 opacity-100' : 'scale-110 opacity-0'); ?>"
                 data-mode="<?php echo e($mode); ?>" aria-hidden="true">
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-950/80 to-navy-900/30" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-br from-teal-500/25 via-transparent to-transparent mix-blend-overlay" aria-hidden="true"></div>

        <div class="relative flex items-start justify-between gap-4">
            <a href="<?php echo e(route('home')); ?>" class="inline-block drop-shadow-lg">
                <img src="<?php echo e(asset('images/logo-tulikarir.png')); ?>" alt="TuliKarir" class="h-12 w-auto rounded-xl bg-white px-3 py-1.5">
            </a>
            <span class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1.5 text-xs font-semibold backdrop-blur-md">
                <span class="relative flex h-2 w-2">
                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal-500 opacity-75"></span>
                    <span class="relative inline-flex h-2 w-2 rounded-full bg-teal-500"></span>
                </span>
                Ramah Tuli · BISINDO
            </span>
        </div>

        <?php $__currentLoopData = $panelKiri; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode => $panel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="mode-panel relative mt-auto <?php echo e($loop->first ? '' : 'hidden'); ?>" data-mode="<?php echo e($mode); ?>">
                <span class="inline-flex items-center gap-2 rounded-full bg-teal-500/20 px-3 py-1 text-xs font-bold uppercase tracking-wider text-teal-100 ring-1 ring-teal-500/40 backdrop-blur">
                    <?php echo e($panel['badge']); ?>

                </span>
                <h2 class="mt-4 text-3xl font-extrabold leading-tight drop-shadow xl:text-4xl"><?php echo e($panel['judul']); ?></h2>
                <p class="mt-3 leading-relaxed text-slate-200"><?php echo e($panel['teks']); ?></p>

                <?php if($mode === 'manual'): ?>
                    <button type="button" class="video-btn group mt-6 flex w-full items-center gap-4 rounded-2xl border border-white/15 bg-white/10 p-3 text-left backdrop-blur-md transition hover:bg-white/15"
                            data-video="<?php echo e($panel['video']); ?>" data-judul="Cara masuk ke akun TuliKarir">
                        <span class="relative grid h-16 w-24 shrink-0 place-items-center overflow-hidden rounded-xl bg-navy-800">
                            <img src="https://images.unsplash.com/photo-<?php echo e($panel['foto']); ?>?auto=format&fit=crop&w=200&q=60" alt="" class="absolute inset-0 h-full w-full object-cover opacity-60">
                            <span class="relative grid h-9 w-9 place-items-center rounded-full bg-teal-500 shadow-lg transition group-hover:scale-110">
                                <svg class="ml-0.5 h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5.14v13.72a1 1 0 0 0 1.52.85l10.79-6.86a1 1 0 0 0 0-1.7L9.52 4.29A1 1 0 0 0 8 5.14Z"/></svg>
                            </span>
                            <span class="absolute bottom-1 right-1 rounded bg-black/60 px-1 text-[10px] font-semibold">0:35</span>
                        </span>
                        <span>
                            <span class="block text-sm font-bold">Dukungan Bahasa Isyarat</span>
                            <span class="mt-0.5 block text-xs text-slate-300">Tonton cara masuk akun dalam BISINDO, lengkap dengan teks.</span>
                        </span>
                    </button>

                    <div class="mt-4 grid grid-cols-2 gap-3">
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-md">
                            <p class="text-2xl font-extrabold">1.250<span class="text-teal-500">+</span></p>
                            <p class="text-xs text-slate-300">Pencari kerja bergabung</p>
                        </div>
                        <div class="rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-md">
                            <p class="text-2xl font-extrabold">85<span class="text-teal-500">+</span></p>
                            <p class="text-xs text-slate-300">Perusahaan mitra</p>
                        </div>
                    </div>
                <?php else: ?>
                    <ul class="mt-6 space-y-3">
                        <?php $__currentLoopData = $fiturRfid; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$emoji, $judul, $ket]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-center gap-4 rounded-2xl border border-white/15 bg-white/10 p-3.5 backdrop-blur-md">
                                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-xl bg-teal-500/20 text-xl ring-1 ring-teal-500/40 text-white" aria-hidden="true"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['e' => $emoji,'polos' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['e' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($emoji),'polos' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></span>
                                <span>
                                    <span class="block text-sm font-bold"><?php echo e($judul); ?></span>
                                    <span class="block text-xs text-slate-300"><?php echo e($ket); ?></span>
                                </span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <p class="relative mt-8 text-xs text-slate-400">&copy; <?php echo e(date('Y')); ?> TuliKarir · Sistem Layanan Pencari Kerja untuk Penyandang Tuli</p>
    </aside>

    
    <main class="flex min-w-0 flex-1 flex-col">
        <header class="flex items-center justify-between px-6 py-5 sm:px-10">
            <a href="<?php echo e(route('home')); ?>" class="lg:hidden">
                <img src="<?php echo e(asset('images/logo-tulikarir.png')); ?>" alt="TuliKarir" class="h-10 w-auto">
            </a>
            <a href="<?php echo e(route('home')); ?>" class="hidden items-center gap-1.5 text-sm font-medium text-slate-500 transition hover:text-teal-600 lg:inline-flex">
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'panah-kiri','class' => 'h-4 w-4']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'panah-kiri','class' => 'h-4 w-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                Kembali ke Beranda
            </a>
            <p class="text-sm">Belum punya akun? <a href="<?php echo e(route('daftar')); ?>" class="font-semibold text-teal-600 hover:underline">Daftar</a></p>
        </header>

        <div class="flex flex-1 items-center justify-center px-6 pb-12 sm:px-10">
            <div class="w-full max-w-lg">
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-teal-600">Selamat datang kembali</p>
                            <h1 class="mt-1 text-2xl font-extrabold text-navy-900">Masuk ke Akun</h1>
                            <p class="mt-1 text-sm">Akses semua layanan TuliKarir untuk mencari kerja yang ramah Tuli.</p>
                        </div>
                        <button type="button" class="video-btn inline-flex shrink-0 items-center gap-1.5 rounded-full bg-navy-900 px-3 py-2 text-xs font-bold text-white lg:hidden"
                                data-video="<?php echo e($panelKiri['manual']['video']); ?>" data-judul="Cara masuk ke akun TuliKarir">
                            BISINDO
                        </button>
                    </div>

                    
                    <div class="mt-6 grid grid-cols-2 gap-1 rounded-xl bg-surface p-1" role="tablist">
                        <?php $__currentLoopData = ['manual' => ['🔑', 'Login Manual'], 'rfid' => ['💳', 'Kartu RFID / Smart ID']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode => [$emoji, $teks]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" role="tab" data-mode="<?php echo e($mode); ?>"
                                    class="mode-tab flex items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold transition <?php echo e($loop->first ? 'bg-navy-900 text-white shadow' : 'text-slate-500 hover:text-navy-900'); ?>">
                                <span aria-hidden="true"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['e' => $emoji]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['e' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($emoji)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></span> <?php echo e($teks); ?>

                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <form id="form-masuk" method="POST" action="<?php echo e(route('masuk.proses')); ?>" class="mode-panel anim-next mt-6 space-y-5" data-mode="manual" novalidate>
                        <?php echo csrf_field(); ?>
                        <?php if($errors->any()): ?>
                            <div class="flex items-center gap-2 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-600" role="alert">
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'peringatan','class' => 'h-5 w-5 shrink-0']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'peringatan','class' => 'h-5 w-5 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                <?php echo e($errors->first()); ?>

                            </div>
                        <?php endif; ?>
                        <div class="field">
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pelamar.daftar.label','data' => ['for' => 'identitas','hint' => 'Tulis username atau email yang kamu pakai saat mendaftar.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('pelamar.daftar.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'identitas','hint' => 'Tulis username atau email yang kamu pakai saat mendaftar.']); ?>Username / Email <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-slate-400">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'orang','tebal' => '1.8','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'orang','tebal' => '1.8','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                </span>
                                <input id="identitas" name="identitas" type="text" required autocomplete="username"
                                       placeholder="username atau nama@email.com" value="<?php echo e(old('identitas')); ?>" class="<?php echo e($input); ?> pl-11">
                            </div>
                        </div>

                        <div class="field">
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pelamar.daftar.label','data' => ['for' => 'password','hint' => 'Kata sandi yang kamu buat saat mendaftar.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('pelamar.daftar.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'password','hint' => 'Kata sandi yang kamu buat saat mendaftar.']); ?>Kata Sandi <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-0 grid w-11 place-items-center text-slate-400">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'kunci','tebal' => '1.8','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'kunci','tebal' => '1.8','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                </span>
                                <input id="password" name="password" type="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" class="<?php echo e($input); ?> pl-11 pr-11">
                                <button type="button" class="toggle-password absolute inset-y-0 right-0 grid w-11 place-items-center text-slate-400 hover:text-navy-900" aria-label="Tampilkan kata sandi">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['nama' => 'mata','tebal' => '1.8','class' => 'h-5 w-5']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['nama' => 'mata','tebal' => '1.8','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                </button>
                            </div>
                            <p id="caps-warning" class="mt-1.5 hidden items-center gap-1.5 text-xs font-semibold text-amber-600">Caps Lock sedang aktif</p>
                        </div>

                        <div class="flex items-center justify-between gap-3">
                            <label class="flex cursor-pointer items-center gap-2 text-sm">
                                <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 accent-teal-600">
                                Ingat saya di perangkat ini
                            </label>
                            <a href="#" class="text-sm font-semibold text-teal-600 hover:underline">Lupa kata sandi?</a>
                        </div>

                        <button type="submit" id="btn-masuk" class="flex w-full items-center justify-center gap-2 rounded-lg bg-navy-900 py-3.5 text-sm font-semibold text-white shadow-lg shadow-navy-900/20 transition hover:-translate-y-0.5 hover:bg-navy-800 disabled:pointer-events-none disabled:opacity-70">
                            <svg id="btn-masuk-spin" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4Z" class="opacity-75"/></svg>
                            <span id="btn-masuk-teks">Masuk ke Akun TuliKarir</span>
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
                        </button>

                        <div class="flex items-center gap-3 text-xs font-semibold uppercase tracking-widest text-slate-400">
                            <span class="h-px flex-1 bg-slate-200"></span> atau <span class="h-px flex-1 bg-slate-200"></span>
                        </div>

                        <button type="button" data-switch="rfid" class="flex w-full items-center gap-4 rounded-xl border border-teal-100 bg-teal-50 p-4 text-left transition hover:border-teal-500">
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['e' => '💳','kotak' => true,'class' => 'grid h-11 w-11 shrink-0 place-items-center rounded-xl text-2xl']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['e' => '💳','kotak' => true,'class' => 'grid h-11 w-11 shrink-0 place-items-center rounded-xl text-2xl']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-bold text-navy-900">Tempelkan Kartu RFID / Smart ID <span class="ml-1 rounded-full bg-teal-500 px-2 py-0.5 text-[10px] font-bold text-white">Cepat</span></span>
                                <span class="block text-xs text-slate-500">Masuk tanpa mengetik email dan kata sandi.</span>
                            </span>
                            <span class="text-sm font-semibold text-teal-600">Pakai →</span>
                        </button>
                    </form>

                    
                    <div class="mode-panel mt-6 hidden" data-mode="rfid">
                        <div id="rfid-box" class="relative overflow-hidden rounded-2xl border-2 border-dashed border-slate-200 bg-surface px-6 py-8 text-center transition-colors duration-300">
                            <div class="relative mx-auto grid h-28 w-28 place-items-center">
                                <span class="rfid-ring absolute inset-0 animate-ping rounded-full bg-teal-500/20"></span>
                                <span class="rfid-ring absolute inset-3 animate-pulse rounded-full bg-teal-500/20"></span>
                                <span id="rfid-icon" class="relative grid h-20 w-20 place-items-center rounded-2xl bg-gradient-to-br from-navy-900 to-navy-700 text-4xl text-white shadow-xl transition"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['e' => '💳','polos' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['e' => '💳','polos' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></span>
                            </div>
                            <h2 class="mt-5 text-lg font-extrabold text-navy-900">Tempelkan Kartu TuliKarir / Smart ID</h2>
                            <p class="mx-auto mt-1 max-w-sm text-sm">Dekatkan kartu ke alat pembaca. Kotak ini akan <b class="text-teal-600">berubah hijau</b> saat kartu terbaca, tanpa bunyi.</p>

                            <p id="rfid-status" class="mt-5 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold text-amber-600 shadow-sm">
                                <span class="h-2.5 w-2.5 animate-pulse rounded-full bg-amber-500"></span>
                                <span id="rfid-status-text">Menunggu kartu ditempelkan…</span>
                            </p>

                            
                            <input id="rfid-reader" type="text" autocomplete="off" inputmode="none" aria-label="Pembaca kartu" class="absolute h-px w-px opacity-0">
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-3">
                            <button type="button" id="btn-ketik-kartu" class="flex items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white py-2.5 text-sm font-semibold text-navy-900 transition hover:border-teal-500">
                                Ketik Nomor Kartu
                            </button>
                            <button type="button" disabled class="flex cursor-not-allowed items-center justify-center gap-2 rounded-lg border border-slate-200 bg-white py-2.5 text-sm font-semibold text-slate-400">
                                Scan QR <span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px]">Segera</span>
                            </button>
                        </div>

                        <form id="form-kartu" class="field mt-4 hidden" novalidate>
                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pelamar.daftar.label','data' => ['for' => 'nomor_kartu','hint' => 'Nomor yang tercetak di bagian belakang kartu TuliKarir atau Smart ID.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('pelamar.daftar.label'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['for' => 'nomor_kartu','hint' => 'Nomor yang tercetak di bagian belakang kartu TuliKarir atau Smart ID.']); ?>Nomor Kartu <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                            <div class="flex gap-2">
                                <input id="nomor_kartu" name="nomor_kartu" type="text" inputmode="numeric" required pattern="[0-9]{6,16}"
                                       data-pattern-msg="Nomor kartu berisi 6–16 angka." placeholder="Contoh: 0012345678" class="<?php echo e($input); ?>">
                                <button type="submit" class="shrink-0 rounded-lg bg-navy-900 px-5 text-sm font-semibold text-white transition hover:bg-navy-800">Masuk</button>
                            </div>
                        </form>

                        <div class="mt-4 flex gap-3 rounded-xl bg-teal-50 p-4 ring-1 ring-teal-100">
                            <span class="text-xl" aria-hidden="true"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['e' => '💡']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['e' => '💡']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></span>
                            <p class="text-sm text-navy-900">Belum punya kartu? Informasi pengambilan kartu dikirim setelah akunmu terverifikasi.</p>
                        </div>
                    </div>
                </div>

                <p class="mt-6 text-center text-sm">Belum memiliki akun TuliKarir? <a href="<?php echo e(route('daftar')); ?>" class="font-semibold text-teal-600 hover:underline">Daftar Sekarang</a></p>
            </div>
        </div>
    </main>
</div>

<?php echo $__env->make('shared.a11y', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php echo $__env->make('shared.video-modal', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>


<div id="toast" class="pointer-events-none fixed inset-x-0 top-5 z-[60] hidden justify-center px-4">
    <div class="pop-in flex max-w-md items-center gap-3 rounded-xl bg-navy-900 px-5 py-4 text-sm font-medium text-white shadow-2xl">
        <span id="toast-icon" class="text-xl" aria-hidden="true">ℹ️</span>
        <span id="toast-text"></span>
    </div>
</div>


<script type="module">
    (() => {
        const { storage, checkField, ikon } = window.TunakerUI;
        const MODE_KEY = 'tunaker_mode_masuk';
        const form = document.getElementById('form-masuk');
        const reader = document.getElementById('rfid-reader');
        const rfidBox = document.getElementById('rfid-box');
        let mode = 'manual';

        const toast = (text, icon = 'ℹ️') => {
            const el = document.getElementById('toast');
            document.getElementById('toast-text').textContent = text;
            document.getElementById('toast-icon').innerHTML = ikon(icon);
            el.classList.replace('hidden', 'flex');
            clearTimeout(toast.timer);
            toast.timer = setTimeout(() => el.classList.replace('flex', 'hidden'), 4000);
        };

        /* ---------- Ganti cara masuk ---------- */
        const setMode = (next) => {
            mode = next;
            storage.set(MODE_KEY, mode);

            document.querySelectorAll('.mode-tab').forEach((tab) => {
                const active = tab.dataset.mode === mode;
                tab.setAttribute('aria-selected', active);
                tab.className = 'mode-tab flex items-center justify-center gap-2 rounded-lg px-3 py-2.5 text-sm font-semibold transition ' +
                    (active ? 'bg-navy-900 text-white shadow' : 'text-slate-500 hover:text-navy-900');
            });
            document.querySelectorAll('.mode-panel').forEach((panel) => {
                const visible = panel.dataset.mode === mode;
                panel.classList.toggle('hidden', !visible);
                if (visible) {
                    panel.classList.remove('anim-next');
                    void panel.offsetWidth;
                    panel.classList.add('anim-next');
                }
            });
            document.querySelectorAll('.side-photo').forEach((img) => {
                const active = img.dataset.mode === mode;
                img.classList.toggle('opacity-100', active);
                img.classList.toggle('scale-100', active);
                img.classList.toggle('opacity-0', !active);
                img.classList.toggle('scale-110', !active);
            });

            if (mode === 'rfid') {
                resetRfid();
                reader.focus();
            }
        };

        document.querySelectorAll('.mode-tab, [data-switch]').forEach((btn) => {
            btn.addEventListener('click', () => setMode(btn.dataset.mode || btn.dataset.switch));
        });

        /* ---------- Login manual ---------- */
        const checkIdentitas = () => checkField(form.identitas);

        form.addEventListener('input', (e) => {
            if (!e.target.closest('.field.is-invalid')) return;
            e.target === form.identitas ? checkIdentitas() : checkField(e.target);
        });

        form.password.addEventListener('keyup', (e) => {
            const caps = e.getModifierState?.('CapsLock');
            document.getElementById('caps-warning').classList.toggle('hidden', !caps);
            document.getElementById('caps-warning').classList.toggle('flex', !!caps);
        });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const ok = [checkIdentitas(), checkField(form.password)];
            if (ok.includes(false)) {
                form.querySelector('.field.is-invalid input')?.focus();
                return;
            }

            const btn = document.getElementById('btn-masuk');
            btn.disabled = true;
            document.getElementById('btn-masuk-spin').classList.remove('hidden');
            document.getElementById('btn-masuk-teks').textContent = 'Memeriksa akun…';

            form.submit();
        });

        /* ---------- Login kartu RFID ---------- */
        const setRfidStatus = (state, text) => {
            const styles = {
                wait: ['text-amber-600', 'bg-amber-500 animate-pulse', 'border-slate-200 bg-surface'],
                ok: ['text-emerald-600', 'bg-emerald-500', 'border-emerald-500 bg-emerald-50'],
                error: ['text-red-600', 'bg-red-500', 'border-red-400 bg-red-50'],
            }[state];
            const status = document.getElementById('rfid-status');
            status.className = `mt-5 inline-flex items-center gap-2 rounded-full bg-white px-4 py-2 text-sm font-semibold shadow-sm ${styles[0]}`;
            status.firstElementChild.className = `h-2.5 w-2.5 rounded-full ${styles[1]}`;
            document.getElementById('rfid-status-text').textContent = text;
            rfidBox.className = `relative overflow-hidden rounded-2xl border-2 px-6 py-8 text-center transition-colors duration-300 ${state === 'wait' ? 'border-dashed' : ''} ${styles[2]}`;
            document.getElementById('rfid-icon').innerHTML = ikon(state === 'ok' ? '✅' : state === 'error' ? '⚠️' : '💳', '', true);
            rfidBox.querySelectorAll('.rfid-ring').forEach((r) => r.classList.toggle('hidden', state !== 'wait'));
            if (state === 'error') {
                rfidBox.classList.remove('shake');
                void rfidBox.offsetWidth;
                rfidBox.classList.add('shake');
            }
        };

        const resetRfid = () => setRfidStatus('wait', 'Menunggu kartu ditempelkan…');

        const loginKartu = (nomor) => {
            if (!/^[0-9]{6,16}$/.test(nomor)) {
                setRfidStatus('error', 'Kartu tidak dikenali. Coba tempelkan lagi.');
                setTimeout(resetRfid, 2500);
                return;
            }
            setRfidStatus('ok', `Kartu terbaca: •••• ${nomor.slice(-4)}`);
            // TODO: kirim nomor kartu ke route POST login-kartu setelah backend siap
            setTimeout(() => toast('Kartu terbaca. Backend login kartu belum disambungkan.', '💳'), 600);
            setTimeout(resetRfid, 3500);
        };

        reader.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter') return;
            e.preventDefault();
            loginKartu(reader.value.trim());
            reader.value = '';
        });

        // Jaga fokus ke pembaca kartu selama mode RFID aktif
        rfidBox.addEventListener('click', () => reader.focus());
        reader.addEventListener('blur', () => {
            if (mode === 'rfid' && document.getElementById('form-kartu').classList.contains('hidden')) {
                setTimeout(() => { if (!document.activeElement || document.activeElement === document.body) reader.focus(); }, 100);
            }
        });

        const formKartu = document.getElementById('form-kartu');
        document.getElementById('btn-ketik-kartu').addEventListener('click', () => {
            formKartu.classList.toggle('hidden');
            if (!formKartu.classList.contains('hidden')) {
                formKartu.classList.add('pop-in');
                formKartu.nomor_kartu.focus();
            }
        });
        formKartu.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!checkField(formKartu.nomor_kartu)) return;
            loginKartu(formKartu.nomor_kartu.value);
            formKartu.reset();
        });
        formKartu.nomor_kartu.addEventListener('input', (e) => {
            if (e.target.closest('.field.is-invalid')) checkField(e.target);
        });

        /* ---------- Mulai ---------- */
        if (storage.get(MODE_KEY) === 'rfid') setMode('rfid');
    })();
</script>
</body>
</html>
<?php /**PATH C:\Users\ryzzx\OneDrive\Pictures\Documents\tunaker-php80\resources\views/pelamar/auth/masuk.blade.php ENDPATH**/ ?>