<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Administrator | E-Mercure Tangerang Center</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex min-h-screen items-center justify-center bg-slate-950 p-5 text-slate-800">
    <form method="POST" action="{{ route('admin.login.post') }}" class="w-full max-w-md rounded-2xl bg-white p-7 shadow-2xl sm:p-9">
        @csrf
        <p class="text-xs font-bold tracking-[.2em] text-amber-800">E-MERCURE TANGERANG CENTER · CRM</p>
        <h1 class="mt-3 text-3xl font-bold">Masuk Admin</h1>
        <p class="mt-2 text-sm text-slate-500">Masuk untuk mengelola aktivitas Sales &amp; Marketing.</p>
        @if($errors->any())<div role="alert" class="mt-5 rounded-lg bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>@endif
        <label class="mt-6 block text-sm font-medium">Email<input name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus class="mt-2 w-full rounded-lg border border-slate-300 p-3 focus:border-amber-600 focus:outline-none"></label>
        <label class="mt-4 block text-sm font-medium">Password<input name="password" type="password" autocomplete="current-password" required class="mt-2 w-full rounded-lg border border-slate-300 p-3 focus:border-amber-600 focus:outline-none"></label>
        <button class="mt-6 w-full rounded-lg bg-amber-800 p-3 font-semibold text-white transition hover:bg-amber-900">Masuk ke Dashboard</button>
        <a href="{{ route('home') }}" class="mt-5 block text-center text-sm text-slate-500 hover:text-amber-800">Kembali ke website</a>
    </form>
</body>
</html>
