<?php $__env->startSection('content'); ?>
    <section class="panel">
        <h2>Resultado do cálculo</h2>

        <div class="result-row">
            <span>Peso líquido:</span>
            <strong><?php echo e(number_format($pesoLiquido, 2, ',', '.')); ?> toneladas</strong>
        </div>

        <div class="result-row">
            <span>Total líquido:</span>
            <strong>R$ <?php echo e(number_format($totalLiquido, 2, ',', '.')); ?></strong>
        </div>

        <a href="/tonelagem" class="button-secondary">Voltar</a>
    </section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layout.site', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /Users/aventureiromax/Desktop/crediaria/resources/views/view_calculos.blade.php ENDPATH**/ ?>