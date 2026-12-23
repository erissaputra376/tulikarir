@props(['nama', 'tebal' => 2])

{{-- Ikon garis (Lucide) untuk panel admin; daftar ikon ada di config/ikon.php --}}
<x-ikon :nama="$nama" :tebal="$tebal" {{ $attributes->merge(['class' => 'h-5 w-5']) }} />
