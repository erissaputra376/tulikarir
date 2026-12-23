@extends('pelamar.layouts.app')

@section('title', 'Daftar Pelatihan')

@php
    $mulaiKelas = now()->locale('id')->next(\Carbon\Carbon::MONDAY);
    $jadwalPilihan = [
        ['Belajar mandiri', 'Mulai kapan saja, belajar sesuai waktumu', '🚀'],
        ['Angkatan 1 · ' . $mulaiKelas->translatedFormat('d M Y'), 'Kelas bersama, ada sesi tanya jawab', '📅'],
        ['Angkatan 2 · ' . $mulaiKelas->copy()->addWeeks(2)->translatedFormat('d M Y'), 'Cocok kalau butuh waktu persiapan', '🗓️'],
    ];
    $dukungan = ['Video BISINDO' => ['🤟', true], 'Subtitle lengkap' => ['🔡', true], 'Modul PDF cetak' => ['📝', false], 'Juru bahasa sesi live' => ['🧑‍🏫', false]];
    $kartuRadio = 'chip flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3.5 transition hover:border-teal-500 peer-checked:border-teal-500 peer-checked:bg-teal-50 peer-focus-visible:ring-4 peer-focus-visible:ring-teal-500/15';
    $fitur = [...$kursus['fitur'], $kursus['bnsp'] ? 'Sertifikat BNSP setelah lulus' : 'Sertifikat penyelesaian'];
@endphp

@section('content')
<div class="mx-auto max-w-5xl space-y-8 lg:space-y-10">

    <a href="{{ route('pelatihan') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-teal-600 hover:underline">
        <span aria-hidden="true">←</span> Kembali ke Pelatihan
    </a>

    {{-- ============ KEPALA HALAMAN ============ --}}
    <section class="relative overflow-hidden rounded-3xl bg-navy-900 p-6 text-white sm:p-8">
        <img src="https://images.unsplash.com/photo-{{ $kursus['foto'] }}?auto=format&fit=crop&w=1200&q=60" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25" aria-hidden="true">
        <div class="absolute inset-0 bg-gradient-to-r from-navy-900 via-navy-900/90 to-navy-800/70" aria-hidden="true"></div>
        <div class="relative max-w-2xl">
            <p class="text-xs font-bold uppercase tracking-widest text-teal-300">Daftar Pelatihan · Gratis</p>
            <h1 class="mt-2 text-2xl font-extrabold leading-snug sm:text-3xl">{{ $kursus['judul'] }}</h1>
            <p class="mt-1 text-slate-300">{{ $kursus['penyelenggara'] }}</p>
            <div class="mt-4 flex flex-wrap gap-2 text-xs font-bold">
                <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/20"><x-ikon e="📚" /> {{ $kursus['modul'] }} modul</span>
                <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/20"><x-ikon e="🗓️" /> {{ $kursus['durasi'] }}</span>
                <span class="rounded-full bg-white/10 px-3 py-1 ring-1 ring-white/20">{{ $kursus['level'] }}</span>
                @if ($kursus['bnsp'])
                    <span class="rounded-full bg-emerald-500 px-3 py-1"><x-ikon e="✓" polos /> Sertifikat BNSP</span>
                @endif
            </div>
        </div>
    </section>

    <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
        {{-- ============ FORMULIR ============ --}}
        <div class="rounded-2xl border border-slate-100 bg-white shadow-sm">
            <form id="form-kursus" class="space-y-6 p-6 sm:p-7" novalidate>
                <div class="field">
                    <span class="mb-2 block text-sm font-semibold text-navy-900">Pilih cara belajar</span>
                    <div class="space-y-2">
                        @foreach ($jadwalPilihan as [$nama, $ket, $emoji])
                            <label class="block">
                                <input type="radio" name="jadwal" value="{{ $nama }}" required @checked($loop->first) class="peer sr-only">
                                <span class="{{ $kartuRadio }}">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-surface text-xl text-teal-600" aria-hidden="true"><x-ikon :e="$emoji" polos /></span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block text-sm font-bold text-navy-900">{{ $nama }}</span>
                                        <span class="block text-xs text-slate-500">{{ $ket }}</span>
                                    </span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="field">
                    <span class="mb-2 block text-sm font-semibold text-navy-900">Dukungan belajar <span class="font-normal text-slate-500">(boleh lebih dari satu)</span></span>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($dukungan as $nama => [$emoji, $default])
                            <label>
                                <input type="checkbox" name="dukungan" value="{{ $nama }}" @checked($default) class="peer sr-only">
                                <span class="chip inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-slate-200 px-3.5 py-2 text-sm font-medium transition hover:border-teal-500 peer-checked:border-teal-500 peer-checked:bg-teal-500 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-teal-500/15"><span aria-hidden="true"><x-ikon :e="$emoji" /></span> {{ $nama }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="field">
                    <span class="mb-2 block text-sm font-semibold text-navy-900">Pengingat jadwal belajar lewat</span>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach (['WhatsApp (teks)' => '📲', 'Email' => '📧'] as $cara => $emoji)
                            <label>
                                <input type="radio" name="pengingat" value="{{ $cara }}" @checked($loop->first) class="peer sr-only">
                                <span class="chip flex cursor-pointer items-center justify-center gap-2 rounded-xl border border-slate-200 py-3 text-sm font-semibold text-navy-900 transition hover:border-teal-500 peer-checked:border-navy-900 peer-checked:bg-navy-900 peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-teal-500/15"><span aria-hidden="true"><x-ikon :e="$emoji" /></span> {{ $cara }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="field">
                    <label class="chip flex cursor-pointer items-start gap-3 rounded-xl border border-transparent bg-surface p-3.5">
                        <input type="checkbox" name="setuju" required data-required-msg="Centang persetujuan ini untuk melanjutkan pendaftaran." class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-teal-600">
                        <span class="text-sm">Saya setuju nama dan kemajuan belajar saya dibagikan kepada penyelenggara untuk keperluan sertifikat.</span>
                    </label>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('pelatihan') }}" class="rounded-lg px-4 py-2.5 text-sm font-semibold text-navy-900 transition hover:bg-slate-100">Batal</a>
                    <button type="submit" id="km-kirim" class="inline-flex items-center gap-2 rounded-lg bg-navy-900 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-navy-900/20 transition hover:bg-teal-600 disabled:pointer-events-none disabled:opacity-70">
                        <svg id="km-spin" class="hidden h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3" class="opacity-25"/><path fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4Z" class="opacity-75"/></svg>
                        <span id="km-kirim-teks">Daftar Sekarang</span>
                    </button>
                </div>
            </form>

            {{-- Layar sukses --}}
            <div id="km-sukses" class="hidden p-6 text-center sm:p-8" role="status">
                <div class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-teal-50 ring-8 ring-teal-50/50">
                    <x-ikon nama="centang-kecil" tebal="3" class="draw-check h-10 w-10 text-teal-500" />
                </div>
                <h2 id="km-sukses-judul" tabindex="-1" class="mt-5 text-2xl font-extrabold text-navy-900 focus:outline-none">Pendaftaran berhasil</h2>
                <p class="mt-1 text-sm font-semibold text-teal-600">{{ $kursus['judul'] }}</p>
                <ol id="km-sukses-langkah" class="mx-auto mt-6 max-w-sm space-y-3 text-left text-sm">
                    <li class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-teal-500 text-xs font-bold text-white">1</span><span>Cara belajar: <b id="km-sukses-jadwal" class="text-navy-900"></b>.</span></li>
                    <li class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-teal-500 text-xs font-bold text-white">2</span><span>Pengingat dikirim lewat <b id="km-sukses-pengingat" class="text-navy-900"></b>. Materi: <b id="km-sukses-dukungan" class="text-navy-900"></b>.</span></li>
                    <li class="flex gap-3"><span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-teal-500 text-xs font-bold text-white">3</span><span>Selesaikan semua modul untuk mendapatkan {{ $kursus['bnsp'] ? 'sertifikat BNSP' : 'sertifikat penyelesaian' }}.</span></li>
                </ol>
                <div class="mt-7 grid gap-3 sm:grid-cols-2">
                    <a href="{{ route('pelatihan') }}#diikuti" class="rounded-lg bg-navy-900 py-3 text-sm font-semibold text-white transition hover:bg-teal-600">Lihat di "Sedang Diikuti"</a>
                    <a href="{{ route('pelatihan') }}" class="rounded-lg border border-slate-200 py-3 text-sm font-semibold text-navy-900 transition hover:border-navy-900">Jelajahi Pelatihan Lain</a>
                </div>
            </div>
        </div>

        {{-- ============ RINGKASAN ============ --}}
        <aside class="space-y-5 lg:sticky lg:top-28 lg:self-start">
            <div class="rounded-2xl bg-teal-50 p-6 ring-1 ring-teal-100">
                <p class="text-xs font-bold uppercase tracking-wider text-teal-600">Yang kamu dapatkan</p>
                <ul class="mt-3 space-y-2 text-sm text-navy-900">
                    @foreach ($fitur as $f)
                        <li class="flex gap-2"><span class="text-teal-500"><x-ikon e="✓" polos /></span> {{ $f }}</li>
                    @endforeach
                </ul>
            </div>
            <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                <p class="font-extrabold text-navy-900">Tentang pelatihan ini</p>
                <p class="mt-2 text-sm leading-relaxed">{{ $kursus['deskripsi'] }}</p>
                <p class="mt-4 text-sm font-bold text-amber-500"><x-ikon e="★" polos /> {{ $kursus['rating'] }} <span class="font-normal text-slate-500">penilaian peserta</span></p>
            </div>
        </aside>
    </div>
</div>
@endsection

@push('scripts')
<script type="module">
    (() => {
        // TODO: simpan pendaftaran ke backend — sementara hanya ditandai di browser
        const { storage, checkField, toast } = window.TunakerUI;
        const KEY = 'tunaker_kursus_terdaftar';
        const ID = @json($slug);
        const $ = (id) => document.getElementById(id);
        const form = $('form-kursus');
        const sukses = $('km-sukses');
        const terdaftar = new Set(storage.get(KEY) || []);

        // Sudah pernah mendaftar: tampilkan layar konfirmasi, bukan formulir
        if (terdaftar.has(ID)) {
            form.classList.add('hidden');
            sukses.classList.remove('hidden');
            $('km-sukses-judul').textContent = 'Kamu sudah terdaftar';
            $('km-sukses-langkah').classList.add('hidden');
            return;
        }

        form.addEventListener('change', (e) => { if (e.target.closest('.field.is-invalid')) checkField(e.target); });

        form.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!checkField(form.setuju)) return;

            const fd = new FormData(form);
            const dukungan = fd.getAll('dukungan');
            const tombol = $('km-kirim');
            tombol.disabled = true;
            $('km-spin').classList.remove('hidden');
            $('km-kirim-teks').textContent = 'Mendaftarkan…';

            setTimeout(() => {
                terdaftar.add(ID);
                storage.set(KEY, [...terdaftar]);

                $('km-sukses-jadwal').textContent = fd.get('jadwal');
                $('km-sukses-pengingat').textContent = fd.get('pengingat');
                $('km-sukses-dukungan').textContent = dukungan.length ? dukungan.join(', ') : 'standar';

                form.classList.add('hidden');
                sukses.classList.remove('hidden');
                sukses.classList.add('pop-in');
                $('km-sukses-judul').focus();
                window.scrollTo({ top: 0, behavior: 'smooth' });
                toast('Pendaftaran pelatihan berhasil.', '✅');
            }, 800);
        });
    })();
</script>
@endpush
