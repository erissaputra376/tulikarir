<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag; ?>
<?php foreach($attributes->onlyProps(['for' => null, 'hint' => null, 'gif' => null, 'optional' => false]) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $attributes = $attributes->exceptProps(['for' => null, 'hint' => null, 'gif' => null, 'optional' => false]); ?>
<?php foreach (array_filter((['for' => null, 'hint' => null, 'gif' => null, 'optional' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
} ?>
<?php $__defined_vars = get_defined_vars(); ?>
<?php foreach ($attributes as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
} ?>
<?php unset($__defined_vars); ?>

<div class="mb-1.5 flex items-center justify-between gap-2">
    <?php if($for): ?>
        <label for="<?php echo e($for); ?>" class="text-sm font-semibold text-navy-900">
            <?php echo e($slot); ?> <?php if($optional): ?><span class="font-normal text-slate-400">(opsional)</span><?php endif; ?>
        </label>
    <?php else: ?>
        <span class="text-sm font-semibold text-navy-900">
            <?php echo e($slot); ?> <?php if($optional): ?><span class="font-normal text-slate-400">(opsional)</span><?php endif; ?>
        </span>
    <?php endif; ?>

    <?php if($hint): ?>
        <button type="button" class="hint-btn inline-flex shrink-0 items-center gap-1 rounded-full bg-teal-50 px-2.5 py-1 text-[11px] font-bold text-teal-600 ring-1 ring-teal-100 transition hover:bg-teal-100" aria-expanded="false">
            <span aria-hidden="true"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['e' => '🤟']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['e' => '🤟']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></span> Isyarat
        </button>
    <?php endif; ?>
</div>

<?php if($hint): ?>
    <div class="hint-box mb-3 hidden overflow-hidden rounded-xl border border-teal-100 bg-teal-50/70">
        <div class="flex gap-3 p-3">
            
            <?php if($gif): ?>
                <img src="<?php echo e($gif); ?>" alt="Isyarat BISINDO" class="h-20 w-20 shrink-0 rounded-lg object-cover">
            <?php else: ?>
                <div class="grid h-20 w-20 shrink-0 place-items-center rounded-lg bg-gradient-to-br from-navy-900 to-navy-700 text-3xl text-white" aria-hidden="true"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ikon','data' => ['e' => '🤟','polos' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? (array) $attributes->getIterator() : [])); ?>
<?php $component->withName('ikon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag && $constructor = (new ReflectionClass(Illuminate\View\AnonymousComponent::class))->getConstructor()): ?>
<?php $attributes = $attributes->except(collect($constructor->getParameters())->map->getName()->all()); ?>
<?php endif; ?>
<?php $component->withAttributes(['e' => '🤟','polos' => true]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></div>
            <?php endif; ?>
            <div class="min-w-0">
                <p class="text-xs font-bold uppercase tracking-wider text-teal-600">Penjelasan singkat</p>
                <p class="mt-1 text-sm leading-relaxed text-navy-900"><?php echo e($hint); ?></p>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php /**PATH C:\Users\ryzzx\OneDrive\Pictures\Documents\tunaker-php80\resources\views/components/pelamar/daftar/label.blade.php ENDPATH**/ ?>