<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') | TuliKarir</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('shared.ikon-data')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-sans text-slate-600 antialiased">

@php
    // Nama dari akun yang sedang login; status komunikasi masih contoh sampai profil tersimpan di database
    $pengguna = ['nama' => auth()->user()?->name ?? 'Pengguna', 'status' => 'Tuli · BISINDO', 'inisial' => mb_strtoupper(mb_substr(auth()->user()?->name ?? 'P', 0, 2))];

    $menu = [
        ['Beranda', 'beranda', 'beranda'],
        ['Rekomendasi Pekerjaan', 'rekomendasi', 'bintang'],
        ['Pelatihan', 'pelatihan', 'pelatihan'],
        ['Konsultasi AI', 'konsultasi', 'obrolan-bulat'],
        ['Lowongan Kerja', 'lowongan', 'lowongan'],
        ['Riwayat Lamaran', 'riwayat', 'jam'],
        ['Profil Saya', 'profil', 'akun'],
    ];

    $notifikasi = [
        ['📅', 'Wawancara besok 10.00 WIB', 'PT Solusi Digital · juru bahasa sudah disiapkan', '5 mnt'],
        ['💼', '6 lowongan baru cocok untukmu', 'Desain, Administrasi, IT', '1 jam'],
        ['✅', 'Lamaran dilihat perusahaan', 'Staff Administrasi · PT Sinar Jaya', 'Kemarin'],
    ];
@endphp

<div class="flex min-h-screen">
    {{-- ============ SIDEBAR ============ --}}
    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-navy-950/50 backdrop-blur-sm lg:hidden"></div>
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col border-r border-slate-100 bg-white transition-transform duration-300 lg:sticky lg:top-0 lg:h-screen lg:w-64 lg:translate-x-0">
        <div class="flex h-20 items-center justify-between px-5">
            <a href="{{ route('beranda') }}"><img src="{{ asset('images/logo-tulikarir.png') }}" alt="TuliKarir" class="h-11 w-auto"></a>
            <button type="button" id="sidebar-close" class="grid h-9 w-9 place-items-center rounded-lg text-slate-400 hover:bg-slate-100 lg:hidden" aria-label="Tutup menu">
                <x-ikon nama="silang" class="h-5 w-5" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-2">
            <p class="px-3 pb-2 text-[11px] font-bold uppercase tracking-widest text-slate-400">Menu</p>
            <ul class="space-y-1.5">
                @foreach ($menu as [$label, $rute, $ikon])
                    @php $aktif = $rute && request()->routeIs($rute, $rute . '.*'); @endphp
                    <li>
                        <a href="{{ $rute ? route($rute) : '#' }}"
                           class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-semibold transition {{ $aktif ? 'bg-navy-900 text-white shadow-lg shadow-navy-900/20' : 'text-slate-600 hover:bg-surface hover:text-navy-900' }}">
                            <x-ikon :nama="$ikon" tebal="1.8" class="h-5 w-5 shrink-0" />
                            {{ $label }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </nav>

        <div class="space-y-3 p-4">
            <div class="rounded-2xl bg-gradient-to-br from-navy-900 to-navy-700 p-4 text-white">
                <p class="text-2xl text-teal-500" aria-hidden="true"><x-ikon e="🤟" polos /></p>
                <p class="mt-2 text-sm font-bold">Butuh juru bahasa?</p>
                <p class="mt-0.5 text-xs text-slate-300">Hubungi layanan bantuan lewat chat atau video call isyarat.</p>
                <a href="#" class="mt-3 block rounded-lg bg-teal-500 py-2 text-center text-xs font-bold transition hover:bg-teal-600">Hubungi Bantuan</a>
            </div>
            <form method="POST" action="{{ route('keluar') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-xl border border-slate-200 py-2.5 text-sm font-semibold text-slate-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">
                    <x-ikon nama="keluar" tebal="1.8" class="h-5 w-5" />
                    Keluar
                </button>
            </form>
        </div>
    </aside>

    {{-- ============ KONTEN ============ --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-30 border-b border-slate-100 bg-white/90 backdrop-blur">
            <div class="flex h-20 items-center gap-3 px-4 sm:px-6 lg:px-8">
                <button type="button" id="sidebar-open" class="grid h-10 w-10 shrink-0 place-items-center rounded-lg text-navy-900 hover:bg-slate-100 lg:hidden" aria-label="Buka menu">
                    <x-ikon nama="menu" class="h-6 w-6" />
                </button>

                <form class="relative min-w-0 flex-1 md:max-w-md" role="search" onsubmit="return false">
                    <x-ikon nama="cari" class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" />
                    <input type="search" placeholder="Cari pekerjaan, pelatihan, atau informasi…" class="w-full rounded-xl border border-slate-200 bg-surface py-2.5 pl-11 pr-4 text-sm text-navy-900 placeholder:text-slate-400 transition focus:border-teal-500 focus:bg-white focus:outline-none focus:ring-4 focus:ring-teal-500/15">
                </form>

                <div class="ml-auto flex items-center gap-2 sm:gap-3">
                    <button type="button" class="video-btn hidden items-center gap-2 rounded-xl border border-teal-100 bg-teal-50 px-3.5 py-2.5 text-sm font-semibold text-teal-600 transition hover:border-teal-500 sm:inline-flex"
                            data-video="" data-judul="Panduan penggunaan sistem TuliKarir">
                        <span aria-hidden="true"><x-ikon e="🤟" /></span> Bahasa Isyarat
                    </button>

                    {{-- Notifikasi visual --}}
                    <div class="relative">
                        <button type="button" id="notif-btn" class="relative grid h-11 w-11 place-items-center rounded-xl border border-slate-200 text-navy-900 transition hover:bg-surface" aria-label="Notifikasi" aria-expanded="false">
                            <x-ikon nama="lonceng" tebal="1.8" class="h-5 w-5" />
                            <span class="absolute -right-1 -top-1 grid h-5 min-w-5 place-items-center rounded-full bg-red-500 px-1 text-[10px] font-bold text-white ring-2 ring-white">{{ count($notifikasi) }}</span>
                        </button>
                        <div id="notif-panel" class="absolute right-0 top-14 hidden w-80 overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-2xl">
                            <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                                <p class="text-sm font-extrabold text-navy-900">Notifikasi</p>
                                <a href="#" class="text-xs font-semibold text-teal-600 hover:underline">Tandai dibaca</a>
                            </div>
                            <ul class="divide-y divide-slate-100">
                                @foreach ($notifikasi as [$emoji, $judul, $ket, $waktu])
                                    <li class="flex gap-3 px-4 py-3 transition hover:bg-surface">
                                        <span class="grid h-9 w-9  place-items-center rounded-lg text-lg shrink-0 bg-surface text-teal-600" aria-hidden="true"><x-ikon :e="$emoji" polos /></span></span>
                                        <span class="min-w-0 flex-1">
                                            <span class="block text-sm font-semibold text-navy-900">{{ $judul }}</span>
                                            <span class="block truncate text-xs text-slate-500">{{ $ket }}</span>
                                        </span>
                                        <span class="shrink-0 text-[11px] text-slate-400">{{ $waktu }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <a href="{{ route('profil') }}" class="flex items-center gap-3 rounded-xl py-1 pl-1 pr-1 transition hover:bg-surface sm:pr-3">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-gradient-to-br from-teal-500 to-navy-800 text-sm font-bold text-white">{{ $pengguna['inisial'] }}</span>
                        <span class="hidden text-left sm:block">
                            <span class="block text-sm font-bold text-navy-900">{{ $pengguna['nama'] }}</span>
                            <span class="block text-xs text-slate-500">{{ $pengguna['status'] }}</span>
                        </span>
                    </a>
                </div>
            </div>
        </header>

        <main class="flex-1 px-4 py-8 sm:px-8 lg:px-12 lg:py-10">
            @yield('content')
        </main>

        <footer class="border-t border-slate-100 bg-white px-4 py-4 text-xs text-slate-500 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="flex items-center gap-1.5"><span class="h-2 w-2 rounded-full bg-teal-500"></span> Standar aksesibilitas WCAG 2.1 AA · Ramah Tuli</p>
                <p>Layanan bantuan WhatsApp (teks): <b class="text-navy-900">0812-0000-0000</b></p>
                <p>&copy; {{ date('Y') }} TuliKarir</p>
            </div>
        </footer>
    </div>
</div>

@include('shared.a11y')
@include('shared.video-modal')
@include('pelamar.partials.lamar-modal')

<script type="module">
    (() => {
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebar-backdrop');
        const toggleSidebar = (open) => {
            sidebar.classList.toggle('-translate-x-full', !open);
            backdrop.classList.toggle('hidden', !open);
        };
        document.getElementById('sidebar-open').addEventListener('click', () => toggleSidebar(true));
        document.getElementById('sidebar-close').addEventListener('click', () => toggleSidebar(false));
        backdrop.addEventListener('click', () => toggleSidebar(false));

        const notifBtn = document.getElementById('notif-btn');
        const notifPanel = document.getElementById('notif-panel');
        notifBtn.addEventListener('click', () => {
            const open = notifPanel.classList.toggle('hidden') === false;
            notifBtn.setAttribute('aria-expanded', open);
            if (open) notifPanel.classList.add('pop-in');
        });
        document.addEventListener('click', (e) => {
            if (!notifPanel.contains(e.target) && !notifBtn.contains(e.target)) notifPanel.classList.add('hidden');
        });
    })();
</script>
@stack('scripts')
</body>
</html>
