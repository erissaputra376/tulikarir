{{-- Peta emoji => [isi ikon, warna] untuk skrip (toast, chip filter, dll.) --}}
<script>window.TUNAKER_IKON = @json(collect(config('ikon.emoji'))->map(fn ($nama) => [config('ikon.ikon')[$nama], config('ikon.warna')[$nama] ?? null])->all());</script>
