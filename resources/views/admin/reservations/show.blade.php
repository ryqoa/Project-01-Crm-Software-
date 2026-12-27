@extends('admin.layout')
@section('title', 'Detail Reservasi')
@section('heading', 'Detail Reservasi')
@section('content')
    <div class="mb-5"><a href="{{ route('admin.reservations') }}" class="text-sm font-medium text-amber-800 hover:underline">← Kembali ke reservasi</a></div>
    <div class="grid gap-5 lg:grid-cols-3">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3 border-b pb-4"><div><p class="text-xs uppercase tracking-wide text-slate-500">Kode reservasi</p><h2 class="mt-1 text-xl font-bold">{{ $reservation->reservation_code }}</h2></div><p class="text-sm text-slate-500">Dipesan {{ $reservation->created_at->format('d M Y, H:i') }}</p></div>
            <dl class="mt-4 grid gap-4 sm:grid-cols-2">
                <div><dt class="text-xs text-slate-500">Nama tamu</dt><dd class="mt-1 font-medium">{{ $reservation->guest->full_name }}</dd></div>
                <div><dt class="text-xs text-slate-500">Email</dt><dd class="mt-1 font-medium">{{ $reservation->guest->email }}</dd></div>
                <div><dt class="text-xs text-slate-500">Nomor telepon</dt><dd class="mt-1 font-medium">{{ $reservation->guest->phone }}</dd></div>
                <div><dt class="text-xs text-slate-500">Kamar</dt><dd class="mt-1 font-medium">{{ $reservation->room->name }}</dd></div>
                <div><dt class="text-xs text-slate-500">Check-in</dt><dd class="mt-1 font-medium">{{ $reservation->check_in->format('d M Y') }}</dd></div>
                <div><dt class="text-xs text-slate-500">Check-out</dt><dd class="mt-1 font-medium">{{ $reservation->check_out->format('d M Y') }}</dd></div>
                <div><dt class="text-xs text-slate-500">Jumlah tamu</dt><dd class="mt-1 font-medium">{{ $reservation->guest_count }} orang</dd></div>
                <div><dt class="text-xs text-slate-500">Total harga</dt><dd class="mt-1 font-semibold text-amber-900">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-xs text-slate-500">Permintaan khusus</dt><dd class="mt-1 whitespace-pre-line">{{ $reservation->special_request ?: 'Tidak ada' }}</dd></div>
            </dl>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <h2 class="font-semibold">Status reservasi</h2>
            <form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="mt-4">@csrf @method('PATCH')
                <select name="status" class="field">@foreach(['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'] as $value => $label)<option value="{{ $value }}" @selected($reservation->status === $value)>{{ $label }}</option>@endforeach</select>
                <button class="mt-3 w-full rounded-lg bg-amber-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-amber-900">Perbarui status</button>
            </form>
            <a href="{{ route('admin.guests.show', $reservation->guest) }}" class="mt-4 block text-sm font-medium text-amber-800 hover:underline">Lihat profil tamu →</a>
        </section>
    </div>
@endsection
