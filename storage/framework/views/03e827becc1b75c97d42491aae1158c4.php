<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aterro Sanitário</title>
    <link rel="stylesheet" href="/css/site.css">
</head>
<body>
    <div class="page-shell">
        <?php echo $__env->make('layout.header', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <main class="content-shell">
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <?php echo $__env->make('layout.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </div>
</body>
</html>
<?php /**PATH /Users/aventureiromax/Desktop/crediaria/resources/views/layout/site.blade.php ENDPATH**/ ?>