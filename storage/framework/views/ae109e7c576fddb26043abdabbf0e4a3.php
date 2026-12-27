<?php $__env->startSection('title', 'Beranda'); ?>
<?php $__env->startSection('content'); ?>
<section class="relative min-h-[520px] bg-cover bg-center" style="background-image: url('https://www.ahstatic.com/photos/b1r6_ho_00_p_2048x1536.jpg')">
    <div class="absolute inset-0 bg-slate-950/55"></div>
    <div class="relative mx-auto max-w-7xl px-5 py-28 text-white md:py-36">
        <p class="text-xs uppercase tracking-[.3em] text-amber-300">Welcome to Tangerang</p>
        <h1 class="brand-script mt-4 max-w-4xl text-6xl md:text-8xl">E-Mercure Tangerang Center</h1>
        <p class="mt-5 max-w-xl text-slate-200">Pengalaman menginap yang terasa personal untuk setiap perjalanan.</p>
        <a href="<?php echo e(route('rooms')); ?>" class="gold mt-8 inline-block rounded-lg px-6 py-3">Jelajahi kamar</a>
        <a href="<?php echo e(route('promotions')); ?>" class="mt-8 inline-block rounded-lg border border-white px-6 py-3">Lihat semua promo</a>
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-14">
    <div class="mb-7 flex items-end justify-between"><div><p class="text-xs font-bold tracking-widest text-amber-700">OUR ACCOMMODATION</p><h2 class="mt-2 text-3xl font-semibold">Pilihan Kamar</h2></div><a class="text-amber-800" href="<?php echo e(route('rooms')); ?>">Lihat semua →</a></div>
    <div class="grid gap-6 md:grid-cols-3">
        <?php $__empty_1 = true; $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <article class="overflow-hidden rounded-xl border bg-white shadow-sm">
                <?php if($room->image_url): ?><img class="h-52 w-full object-cover" src="<?php echo e(\Illuminate\Support\Str::startsWith($room->image_url, ['http://', 'https://']) ? $room->image_url : \Illuminate\Support\Facades\Storage::disk('public')->url($room->image_url)); ?>" alt="<?php echo e($room->name); ?>"><?php else: ?><div class="h-52 bg-slate-200"></div><?php endif; ?>
                <div class="p-5"><h3 class="text-lg font-semibold"><?php echo e($room->name); ?></h3><p class="mt-2 text-sm text-slate-500"><?php echo e($room->description); ?></p><p class="mt-4 font-bold text-amber-800">Rp <?php echo e(number_format($room->price_per_night, 0, ',', '.')); ?> <small class="font-normal text-slate-500">/ malam</small></p></div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Belum ada kamar.</p><?php endif; ?>
    </div>
</section>

<section class="bg-slate-900 py-14 text-white">
    <div class="mx-auto max-w-7xl px-5"><div class="flex flex-wrap items-end justify-between gap-4"><div><p class="text-xs font-bold tracking-widest text-amber-300">MOMEN SPESIAL, HARGA SPESIAL</p><h2 class="mt-2 text-3xl font-semibold">Promo pilihan</h2></div><a href="<?php echo e(route('promotions')); ?>" class="text-amber-300">Semua promo →</a></div>
        <div class="mt-7 grid gap-5 md:grid-cols-3">
            <?php $__empty_1 = true; $__currentLoopData = $promos; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><article class="rounded-xl bg-white/10 p-6"><b class="text-3xl text-amber-300"><?php echo e($promo->discount_percent); ?>% OFF</b><h3 class="mt-3 text-xl"><?php echo e($promo->title); ?></h3><p class="mt-2 text-sm text-slate-300"><?php echo e($promo->description); ?></p><p class="mt-4 text-xs text-slate-400">Berlaku hingga <?php echo e($promo->end_date->format('d M Y')); ?></p></article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><p>Promo baru segera hadir.</p><?php endif; ?>
        </div>
    </div>
</section>

<section class="mx-auto max-w-7xl px-5 py-14">
    <p class="text-xs font-bold tracking-widest text-amber-700">STAY YOUR WAY</p><h2 class="mt-2 text-3xl font-semibold">Pengalaman untuk setiap tamu</h2><p class="mt-2 max-w-2xl text-slate-600">Pilih profil saat reservasi agar tim kami dapat menyesuaikan layanan dan rekomendasi promo.</p>
    <div class="mt-7 grid grid-cols-2 gap-4 md:grid-cols-4">
        <?php $__currentLoopData = ['anak' => 'Anak', 'dewasa' => 'Dewasa', 'keluarga' => 'Keluarga', 'lansia' => 'Lansia']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $segment => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <article class="rounded-xl border bg-white p-5 text-center"><img src="<?php echo e(asset('images/guest-segments/'.$segment.'.svg')); ?>" alt="Sketsa <?php echo e(strtolower($label)); ?>" class="mx-auto h-24 w-24"><h3 class="mt-3 font-semibold"><?php echo e($label); ?></h3></article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\hotel-crm-laravel\resources\views/home.blade.php ENDPATH**/ ?>