<?php $__env->startSection('content'); ?>
    <section class="panel">
        <h2>Calcular tonelagem</h2>

        <form method="POST" action="/calc_tonelagem" class="form-stack">
            <?php echo csrf_field(); ?>
            <label>
                Peso bruto (toneladas)
                <input type="number" name="pesoBruto" step="0.01" min="0" value="<?php echo e(old('pesoBruto', '')); ?>" required>
            </label>

            <label>
                Tara (toneladas) — peso do caminhão vazio
                <input type="number" name="tara" step="0.01" min="0" value="<?php echo e(old('tara', '')); ?>" required>
            </label>

            <label>
                Valor por tonelada
                <input type="number" name="valorTonelada" step="0.01" min="0" value="<?php echo e(old('valorTonelada', '')); ?>" required>
            </label>

            <button type="submit">Calcular</button>
        </form>

        <?php if($errors->any()): ?>
            <div class="alert">
                <ul>
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.site', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/aventureiromax/Desktop/crediaria/resources/views/view_tonelagem.blade.php ENDPATH**/ ?>