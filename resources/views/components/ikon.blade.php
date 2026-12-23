@props(['e' => null, 'nama' => null, 'tebal' => 2, 'polos' => false, 'warna' => null, 'kotak' => false])

@php
    // Terima nama ikon, atau emoji lama (dipetakan lewat config/ikon.php)
    $kunci = $nama ?? (config('ikon.emoji')[str_replace("\u{FE0F}", '', (string) $e)] ?? 'info');
    $isi = config('ikon.ikon')[$kunci] ?? config('ikon.ikon.info');
    $dasar = $warna ?? (config('ikon.warna')[$kunci] ?? '#1d66ee');

    // kotak = kotak gradien seukuran class, ikon putih (untuk ikon fitur yang besar).
    // Selain itu ikon biasa yang ikut warna teks; beri warna= bila perlu aksen.
    $mode = $kotak ? 'kotak' : 'biasa';
    $gradien = "background: linear-gradient(135deg, color-mix(in srgb, {$dasar}, white 18%), color-mix(in srgb, {$dasar}, black 12%))";
    $atribut = $attributes->has('class') ? $attributes : $attributes->merge(['class' => 'inline-block h-[1em] w-[1em] shrink-0 align-[-0.125em]']);
@endphp
@if ($mode === 'kotak')
    <span {{ $attributes->class(['grid shrink-0 place-items-center text-white shadow-md']) }} style="{{ $gradien }}" aria-hidden="true"><svg class="h-[1em] w-[1em]" fill="none" viewBox="0 0 24 24" stroke-width="{{ $tebal }}" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">{!! $isi !!}</svg></span>
@else
    <svg {{ $atribut }} @if ($warna) style="color: {{ $warna }}" @endif fill="none" viewBox="0 0 24 24" stroke-width="{{ $tebal }}" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $isi !!}</svg>
@endif
