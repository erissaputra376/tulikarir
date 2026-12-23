<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['e' => null, 'nama' => null, 'tebal' => 2, 'polos' => false, 'warna' => null, 'kotak' => false]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['e' => null, 'nama' => null, 'tebal' => 2, 'polos' => false, 'warna' => null, 'kotak' => false]); ?>
<?php foreach (array_filter((['e' => null, 'nama' => null, 'tebal' => 2, 'polos' => false, 'warna' => null, 'kotak' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<?php
    // Terima nama ikon, atau emoji lama (dipetakan lewat config/ikon.php)
    $kunci = $nama ?? (config('ikon.emoji')[str_replace("\u{FE0F}", '', (string) $e)] ?? 'info');
    $isi = config('ikon.ikon')[$kunci] ?? config('ikon.ikon.info');
    $dasar = $warna ?? (config('ikon.warna')[$kunci] ?? '#1d66ee');

    // kotak = kotak gradien seukuran class, ikon putih (untuk ikon fitur yang besar).
    // Selain itu ikon biasa yang ikut warna teks; beri warna= bila perlu aksen.
    $mode = $kotak ? 'kotak' : 'biasa';
    $gradien = "background: linear-gradient(135deg, color-mix(in srgb, {$dasar}, white 18%), color-mix(in srgb, {$dasar}, black 12%))";
    $atribut = $attributes->has('class') ? $attributes : $attributes->merge(['class' => 'inline-block h-[1em] w-[1em] shrink-0 align-[-0.125em]']);
?>
<?php if($mode === 'kotak'): ?>
    <span <?php echo e($attributes->class(['grid shrink-0 place-items-center text-white shadow-md'])); ?> style="<?php echo e($gradien); ?>" aria-hidden="true"><svg class="h-[1em] w-[1em]" fill="none" viewBox="0 0 24 24" stroke-width="<?php echo e($tebal); ?>" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"><?php echo $isi; ?></svg></span>
<?php else: ?>
    <svg <?php echo e($atribut); ?> <?php if($warna): ?> style="color: <?php echo e($warna); ?>" <?php endif; ?> fill="none" viewBox="0 0 24 24" stroke-width="<?php echo e($tebal); ?>" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?php echo $isi; ?></svg>
<?php endif; ?>
<?php /**PATH C:\Users\ryzzx\OneDrive\Pictures\Documents\tunaker-php80\resources\views/components/ikon.blade.php ENDPATH**/ ?>