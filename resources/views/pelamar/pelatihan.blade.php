@extends('pelamar.layouts.app')

@section('title', 'Pelatihan')

@php
    // CONTOH data — ganti dengan data pelatihan dari database
    $kategori = ['semua' => 'Semua Pelatihan', 'diikuti' => 'Sedang Diikuti', 'desain' => 'Desain & Kreatif',
                 'teknologi' => 'Teknologi & Coding', 'administrasi' => 'Administrasi Kantor', 'bahasa' => 'Bahasa & Literasi'];

    $kursus = config('pelatihan.kursus');

    $sertifikat = [
        ['Junior Graphic Designer', 'Badan Nasional Sertifikasi Profesi (BNSP)', 'Berlaku sampai 2027', '🏅'],
        ['Literasi Digital Perkantoran', 'Kementerian Ketenagakerjaan RI', 'Berlaku seumur hidup', '📜'],
    ];
@endphp

@section('content')
<div class="mx-auto max-w-7xl space-y-8 lg:space-y-10">
    <x-pelamar.halaman.judul judul="Pelatihan & Sertifikasi Kerja Inklusif" badge="Kurikulum Ramah Tuli Teruji" badge-ikon="centang-kecil"
                     deskripsi="Tingkatkan keterampilan kerja dengan pelatihan berbahasa isyarat (BISINDO), subtitle lengkap, dan sertifikat yang terakreditasi Kemnaker & BNSP.">
        <div class="rounded-2xl border border-slate-100 bg-white px-5 py-3 text-center shadow-sm">
            <p class="text-2xl font-extrabold text-navy-900">18</p>
            <p class="text-xs text-slate-500">Modul terbuka</p>
        </div>
        <div class="rounded-2xl border border-slate-100 bg-white px-5 py-3 text-center shadow-sm">
            <p class="text-2xl font-extrabold text-teal-600">{{ count($sertifikat) }}</p>
            <p class="text-xs text-slate-500">Tersertifikasi</p>
        </div>
    </x-pelamar.halaman.judul>

    {{-- ============ SEDANG DIPELAJARI ============ --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-navy-900 via-navy-800 to-navy-700 p-6 text-white sm:p-8">
        <div class="absolute -right-16 -top-16 h-56 w-56 rounded-full bg-teal-500/25 blur-3xl" aria-hidden="true"></div>
        <div class="relative grid items-center gap-6 md:grid-cols-[1fr_auto]">
            <div>
                <div class="flex flex-wrap gap-2 text-xs font-bold">
                    <span class="rounded-full bg-teal-500 px-3 py-1">Sedang dipelajari</span>
                    <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/20">Modul 4 dari 6 · <x-ikon e="🤟" /> BISINDO</span>
                </div>
                <h2 class="mt-3 text-xl font-extrabold sm:text-2xl">Desain Grafis Komersial & Branding Visual</h2>
                <p class="mt-1 text-sm text-slate-300">Selanjutnya, Modul 4: membuat identitas merek, mockup kemasan, dan pitching portofolio.</p>
                <div class="mt-5 max-w-lg">
                    <div class="flex justify-between text-xs font-semibold">
                        <span>Progres belajar</span>
                        <span class="text-teal-500">75%</span>
                    </div>
                    <div class="mt-1.5 h-2.5 overflow-hidden rounded-full bg-white/15">
                        <div class="h-full rounded-full bg-gradient-to-r from-teal-500 to-emerald-400" style="width: 75%"></div>
                    </div>
                    <p class="mt-2 text-xs text-slate-300">Selesaikan 2 modul lagi untuk mendapat sertifikat BNSP.</p>
                </div>
            </div>
            <a href="#" class="inline-flex items-center justify-center gap-2 rounded-xl bg-teal-500 px-6 py-3 text-sm font-bold transition hover:bg-teal-600">
                ▶ Lanjutkan Belajar
            </a>
        </div>
    </section>

    <div class="grid gap-6 xl:grid-cols-[1fr_20rem]">
        <div class="min-w-0">
            {{-- Kategori --}}
            <div class="flex gap-2 overflow-x-auto pb-1" role="tablist">
                @foreach ($kategori as $kunci => $teks)
                    @php
                        $jumlah = match ($kunci) {
                            'semua' => count($kursus),
                            'diikuti' => collect($kursus)->whereNotNull('progres')->count(),
                            default => collect($kursus)->where('kategori', $kunci)->count(),
                        };
                    @endphp
                    <button type="button" data-kategori="{{ $kunci }}"
                            class="kategori-btn shrink-0 rounded-full border px-4 py-2 text-xs font-semibold transition {{ $loop->first ? 'border-navy-900 bg-navy-900 text-white' : 'border-slate-200 bg-white text-slate-600 hover:border-teal-500' }}">
                        {{ $teks }} <span class="opacity-70" data-hitung="{{ $kunci }}">({{ $jumlah }})</span>
                    </button>
                @endforeach
            </div>

            {{-- Daftar kursus --}}
            <div id="daftar-kursus" class="mt-5 grid gap-5 md:grid-cols-2">
                @foreach ($kursus as $k)
                    <article class="kursus group flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition hover:-translate-y-1 hover:shadow-xl"
                             data-id="{{ \Illuminate\Support\Str::slug($k['judul']) }}" data-kategori="{{ $k['kategori'] }}" data-diikuti="{{ $k['progres'] ? 1 : 0 }}">
                        <div class="relative aspect-[16/8] overflow-hidden bg-slate-100">
                            <img src="https://images.unsplash.com/photo-{{ $k['foto'] }}?auto=format&fit=crop&w=700&q=70" alt="" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            <div class="absolute left-3 top-3 flex gap-1.5">
                                <span class="rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold text-navy-900 shadow">{{ $k['level'] }}</span>
                                @if ($k['bnsp'])
                                    <span class="rounded-full bg-emerald-500 px-2.5 py-1 text-[11px] font-bold text-white shadow"><x-ikon e="✓" polos /> BNSP</span>
                                @endif
                            </div>
                            <span class="absolute bottom-3 right-3 rounded-full bg-navy-900/85 px-2.5 py-1 text-[11px] font-bold text-white backdrop-blur">Video BISINDO</span>
                        </div>
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="truncate font-semibold text-teal-600">{{ $k['penyelenggara'] }}</span>
                                <span class="shrink-0 font-bold text-amber-500"><x-ikon e="★" polos /> {{ $k['rating'] }}</span>
                            </div>
                            <h2 class="mt-1.5 font-extrabold leading-snug text-navy-900">{{ $k['judul'] }}</h2>
                            <p class="mt-1.5 text-sm leading-relaxed">{{ $k['deskripsi'] }}</p>
                            <ul class="mt-3 space-y-1 text-xs text-navy-900">
                                @foreach ($k['fitur'] as $f)
                                    <li class="flex gap-2"><span class="text-teal-500"><x-ikon e="✓" polos /></span> {{ $f }}</li>
                                @endforeach
                            </ul>
                            <div class="mt-auto pt-4">
                                @if ($k['progres'])
                                    <div class="flex justify-between text-xs font-semibold">
                                        <span class="text-navy-900">Progres</span>
                                        <span class="text-teal-600">{{ $k['progres'] }}%</span>
                                    </div>
                                    <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-slate-100">
                                        <div class="h-full rounded-full bg-gradient-to-r from-teal-500 to-navy-800" style="width: {{ $k['progres'] }}%"></div>
                                    </div>
                                @endif
                                <div class="mt-3 flex items-center justify-between gap-3 border-t border-slate-100 pt-4">
                                    <p class="text-xs text-slate-500"><x-ikon e="📚" /> {{ $k['modul'] }} modul<br><x-ikon e="🗓️" /> {{ $k['durasi'] }}</p>
                                    @if ($k['progres'])
                                        <a href="#" class="rounded-lg bg-teal-50 px-4 py-2.5 text-xs font-bold text-teal-600 transition hover:bg-teal-100">Lanjutkan</a>
                                    @else
                                        <a href="{{ route('pelatihan.daftar', \Illuminate\Support\Str::slug($k['judul'])) }}" data-daftar-kursus class="rounded-lg bg-navy-900 px-4 py-2.5 text-xs font-bold text-white transition hover:bg-teal-600">Daftar Gratis</a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
            <p id="kursus-kosong" class="mt-5 hidden rounded-2xl border border-dashed border-slate-200 bg-white p-8 text-center text-sm">Belum ada pelatihan di kategori ini.</p>
        </div>

        {{-- ============ PANEL KANAN ============ --}}
        <aside class="space-y-4">
            <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="font-extrabold text-navy-900">Sertifikasi Saya</p>
                    <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[11px] font-bold text-emerald-600">{{ count($sertifikat) }} terverifikasi</span>
                </div>
                <p class="mt-1 text-xs text-slate-500">Sertifikat otomatis ditambahkan ke profil & CV-mu.</p>
                <ul class="mt-4 space-y-3">
                    @foreach ($sertifikat as [$nama, $penerbit, $masa, $emoji])
                        <li class="flex items-start gap-3 rounded-xl border border-slate-100 p-3">
                            <span class="grid h-10 w-10  place-items-center rounded-lg text-xl shrink-0 bg-surface text-teal-600" aria-hidden="true"><x-ikon :e="$emoji" polos /></span></span>
                            <span class="min-w-0 flex-1">
                                <span class="block text-sm font-bold leading-snug text-navy-900">{{ $nama }}</span>
                                <span class="block text-[11px] text-slate-500">{{ $penerbit }}</span>
                                <span class="block text-[11px] font-semibold text-teal-600">{{ $masa }}</span>
                            </span>
                            <a href="#" class="grid h-8 w-8 shrink-0 place-items-center rounded-lg text-slate-400 hover:bg-surface hover:text-navy-900" aria-label="Unduh sertifikat {{ $nama }}">
                                <x-ikon nama="unduh" class="h-4 w-4" />
                            </a>
                        </li>
                    @endforeach
                </ul>
                <a href="{{ route('profil') }}" class="mt-4 block rounded-lg border border-slate-200 py-2.5 text-center text-xs font-bold text-navy-900 transition hover:border-navy-900">Tampilkan di Portofolio</a>
            </div>

            <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-navy-900 to-navy-700 p-5 text-white">
                <div class="absolute -bottom-10 -right-10 h-32 w-32 rounded-full bg-teal-500/30 blur-2xl" aria-hidden="true"></div>
                <span class="relative text-[11px] font-bold uppercase tracking-widest text-teal-500">Kamus Isyarat Kerja</span>
                <p class="relative mt-2 text-lg font-extrabold leading-snug">Kamus Isyarat Istilah Perkantoran</p>
                <p class="relative mt-1 text-sm text-slate-300">Pelajari isyarat untuk istilah seperti "rapat", "deadline", dan "kontrak kerja" dalam BISINDO.</p>
                <button type="button" class="video-btn relative mt-4 w-full rounded-lg bg-teal-500 py-2.5 text-sm font-bold transition hover:bg-teal-600"
                        data-video="" data-judul="Kamus isyarat istilah perkantoran">Buka Kamus Isyarat</button>
            </div>
        </aside>
    </div>
</div>

@endsection

@push('scripts')
<script type="module">
    (() => {
        const { toast, ikon } = window.TunakerUI;
        const kursus = document.querySelectorAll('.kursus');

        document.querySelectorAll('.kategori-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.kategori-btn').forEach((b) => {
                    const aktif = b === btn;
                    b.classList.toggle('border-navy-900', aktif);
                    b.classList.toggle('bg-navy-900', aktif);
                    b.classList.toggle('text-white', aktif);
                    b.classList.toggle('border-slate-200', !aktif);
                    b.classList.toggle('bg-white', !aktif);
                    b.classList.toggle('text-slate-600', !aktif);
                });
                const k = btn.dataset.kategori;
                let tampil = 0;
                kursus.forEach((el) => {
                    const show = k === 'semua' || (k === 'diikuti' ? el.dataset.diikuti === '1' : el.dataset.kategori === k);
                    el.classList.toggle('hidden', !show);
                    if (show) { tampil++; el.classList.remove('pop-in'); void el.offsetWidth; el.classList.add('pop-in'); }
                });
                document.getElementById('kursus-kosong').classList.toggle('hidden', tampil > 0);
            });
        });

        /* ---------- Hitungan tab "Sedang Diikuti" ---------- */
        const hitung = () => {
            const n = [...kursus].filter((el) => el.dataset.diikuti === '1').length;
            document.querySelectorAll('[data-hitung="diikuti"]').forEach((el) => { el.textContent = `(${n})`; });
        };

        /* ---------- Tandai pelatihan yang sudah didaftarkan ---------- */
        // TODO: simpan pendaftaran ke backend — sementara hanya ditandai di browser
        const { storage } = window.TunakerUI;
        const KEY = 'tunaker_kursus_terdaftar';
        const terdaftar = new Set(storage.get(KEY) || []);

        const tandai = () => {
            kursus.forEach((card) => {
                if (!terdaftar.has(card.dataset.id)) return;
                card.dataset.diikuti = '1';
                const btn = card.querySelector('[data-daftar-kursus]');
                if (btn) {
                    btn.classList.add('is-terkirim');
                    btn.innerHTML = `${ikon('✓')} Terdaftar`;
                }
            });
            hitung();
        };

        tandai();

        // Datang dari halaman pendaftaran: langsung buka tab "Sedang Diikuti"
        if (location.hash === '#diikuti') document.querySelector('.kategori-btn[data-kategori="diikuti"]')?.click();
    })();
</script>
@endpush
