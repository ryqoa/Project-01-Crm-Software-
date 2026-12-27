<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hotel CRM') | E-Mercure Tangerang Center</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sacramento&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Inter, system-ui, sans-serif; }
        .brand-script { font-family: Sacramento, cursive; }
        .gold { background: #a8793d; color: #fff; }
        .field { width: 100%; border: 1px solid #d1d5db; border-radius: 9px; padding: 12px; background: white; }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-slate-50 text-slate-800">
    <header class="sticky top-0 z-30 border-b bg-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-5 py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-lg bg-[#08052e]"><img src="https://ik.imgkit.net/3vlqs5axxjf/BTNE/uploadedImages/import/bbt/2019/04/accor-new-logo.jpg" alt="Accor" class="h-full w-full object-cover"></span>
                <span class="brand-script text-3xl leading-none">E-Mercure Tangerang Center</span>
            </a>
            <nav class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('home') }}">Home</a>
                <a href="{{ route('rooms') }}">Kamar</a>
                <a href="{{ route('promotions') }}">Promo</a>
                <a href="{{ route('survey.create') }}">Survei</a>
                <a href="{{ route('admin.login') }}">Admin</a>
                @auth
                    <form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-lg border px-3 py-2">{{ auth()->user()->name }} · Keluar</button></form>
                @else
                    <a class="rounded-lg border px-3 py-2" href="{{ route('login') }}">Login customer</a>
                @endauth
                <a class="gold rounded-lg px-4 py-2" href="{{ route('booking.create') }}">Reservasi</a>
            </nav>
        </div>
    </header>
    <main class="flex-1">
        @if(session('success'))<div class="mx-auto max-w-7xl bg-green-50 p-4 text-green-800">{{ session('success') }}</div>@endif
        @yield('content')
    </main>
    <footer class="mt-16 bg-slate-950 text-slate-300">
        <div class="mx-auto grid max-w-7xl gap-6 p-8 md:grid-cols-3">
            <div><b class="brand-script text-3xl text-white">E-Mercure Tangerang Center</b><p class="mt-3 text-sm">Kenyamanan dan pelayanan terbaik di setiap perjalanan.</p></div>
            <div><b class="text-white">Navigasi</b><p class="mt-3 text-sm"><a href="{{ route('rooms') }}">Kamar</a> · <a href="{{ route('promotions') }}">Promo</a> · <a href="{{ route('survey.create') }}">Survei tamu</a></p></div>
            <div><b class="text-white">Akun</b><p class="mt-3 text-sm"><a href="{{ route('login') }}">Login customer</a> · <a href="{{ route('admin.login') }}">Login admin</a></p></div>
        </div>
        <p class="border-t border-slate-800 p-4 text-center text-xs text-slate-500">© {{ date('Y') }} E-Mercure Tangerang Center · Guest Relations CRM</p>
    </footer>
</body>
</html>
