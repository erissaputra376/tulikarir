
<script>window.TUNAKER_IKON = <?php echo json_encode(collect(config('ikon.emoji'))->map(fn ($nama) => [config('ikon.ikon')[$nama], config('ikon.warna')[$nama] ?? null])->all(), 512) ?>;</script>
<?php /**PATH C:\Users\ryzzx\OneDrive\Pictures\Documents\tunaker-php80\resources\views/shared/ikon-data.blade.php ENDPATH**/ ?>