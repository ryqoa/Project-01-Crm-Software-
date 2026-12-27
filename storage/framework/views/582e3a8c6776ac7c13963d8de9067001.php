<?php $__env->startSection('title', 'Login Customer'); ?>
<?php $__env->startSection('content'); ?>
<section class="mx-auto max-w-lg px-5 py-20 text-center">
    <p class="brand-script text-4xl text-amber-800">E-Mercure Tangerang Center</p>
    <h1 class="mt-3 text-3xl font-semibold">Masuk untuk reservasi</h1>
    <p class="mt-3 text-slate-600">Jelajahi kamar dan promo tanpa login. Masuk dengan Google saat siap melanjutkan reservasi.</p>
    <?php if($errors->any()): ?><div class="mt-6 rounded-lg bg-red-50 p-4 text-left text-sm text-red-800"><?php echo e($errors->first()); ?></div><?php endif; ?>
    <a href="<?php echo e(route('login.google')); ?>" class="mt-7 inline-flex w-full items-center justify-center gap-3 rounded-lg border border-slate-300 bg-white px-5 py-3 font-semibold shadow-sm hover:bg-slate-50"><span class="text-xl font-bold text-blue-600">G</span> Lanjutkan dengan Google</a>
    <a href="<?php echo e(route('admin.login')); ?>" class="mt-5 inline-block text-sm text-slate-600 underline">Login administrator</a>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\hotel-crm-laravel\resources\views/auth/login.blade.php ENDPATH**/ ?>