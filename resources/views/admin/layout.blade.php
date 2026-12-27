<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin Hotel CRM') | E-Mercure Tangerang Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        .field { width: 100%; border: 1px solid #cbd5e1; border-radius: .65rem; padding: .7rem .85rem; background: #fff; }
        .field:focus { outline: 2px solid #d6a64e; outline-offset: 1px; }
        .gold { background: #a8793d; color: #fff; }
    </style>
</head>
<body class="min-h-screen bg-slate-100 text-slate-800">
<div class="min-h-screen md:flex">
    <aside class="bg-slate-950 text-white md:min-h-screen md:w-64 md:shrink-0">
        <div class="px-5 py-5 md:px-6">
            <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold tracking-wide">E-MERCURE TANGERANG CENTER</a>
            <p class="mt-1 text-xs text-slate-400">SALES &amp; MARKETING CRM</p>
        </div>
        <nav class="flex flex-wrap gap-1 px-3 pb-4 text-sm md:block md:space-y-1 md:px-3">
            @foreach([
                ['admin.dashboard', 'Dashboard'],
                ['admin.rooms', 'Manajemen Kamar'],
                ['admin.promotions', 'Manajemen Promo'],
                ['admin.reservations', 'Data Reservasi'],
                ['admin.guests', 'Data Tamu'],
                ['admin.feedback', 'Survei & Keluhan'],
            ] as [$routeName, $label])
                <a href="{{ route($routeName) }}" class="rounded-lg px-3 py-2.5 hover:bg-slate-800 {{ request()->routeIs($routeName) || ($routeName === 'admin.reservations' && request()->routeIs('admin.reservations.show')) || ($routeName === 'admin.guests' && request()->routeIs('admin.guests.show')) || ($routeName === 'admin.rooms' && request()->routeIs('admin.rooms.edit')) || ($routeName === 'admin.promotions' && request()->routeIs('admin.promotions.edit')) ? 'block bg-slate-800 text-amber-300' : 'block text-slate-300' }}">
                    {{ $label }}
                </a>
            @endforeach
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="block rounded-lg px-3 py-2.5 text-slate-300 hover:bg-slate-800">Lihat Website ↗</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="md:mt-8">
                @csrf
                <button class="rounded-lg px-3 py-2.5 text-slate-400 hover:bg-slate-800 hover:text-white">Keluar</button>
            </form>
        </nav>
    </aside>
    <main class="min-w-0 flex-1 p-4 sm:p-6 lg:p-8">
        <div class="mx-auto max-w-7xl">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.18em] text-amber-800">Hotel CRM</p>
                    <h1 class="mt-1 text-2xl font-bold text-slate-900">@yield('heading', 'Dashboard')</h1>
                </div>
                <p class="text-sm text-slate-500">{{ auth()->user()->name }}</p>
            </div>
            @if(session('success'))
                <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div role="alert" class="mb-5 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                    <p class="font-semibold">Periksa kembali data yang dimasukkan.</p>
                    <ul class="mt-1 list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                </div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
@stack('scripts')
</body>
</html>
