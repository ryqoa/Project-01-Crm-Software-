@extends('admin.layout')
@section('title', 'Detail Tamu')
@section('heading', 'Profil & Riwayat Tamu')
@section('content')
<a href="{{ route('admin.guests') }}" class="text-sm font-medium text-amber-800 hover:underline">← Kembali ke data tamu</a>
<section class="mt-4 rounded-2xl border bg-white p-5 shadow-sm">
    <div class="grid gap-4 sm:grid-cols-4"><div><p class="text-xs text-slate-500">Nama lengkap</p><p class="mt-1 font-semibold">{{ $guest->full_name }}</p></div><div><p class="text-xs text-slate-500">Email</p><p class="mt-1 font-semibold">{{ $guest->email }}</p></div><div><p class="text-xs text-slate-500">Nomor telepon</p><p class="mt-1 font-semibold">{{ $guest->phone }}</p></div><div><p class="text-xs text-slate-500">Profil tamu</p><p class="mt-1 font-semibold capitalize">{{ $guest->guest_segment }}</p></div></div>
    <form method="POST" action="{{ route('admin.guests.update', $guest) }}" class="mt-6 grid gap-4 border-t pt-5 sm:grid-cols-3">@csrf @method('PUT')
        <label class="text-sm font-medium">Tanggal lahir<input class="field mt-2" type="date" name="birthday" value="{{ $guest->birthday?->format('Y-m-d') }}"></label>
        <label class="text-sm font-medium">Membership<select class="field mt-2" name="membership_tier">@foreach(['Classic', 'Silver', 'Gold', 'Platinum'] as $tier)<option @selected($guest->membership_tier === $tier)>{{ $tier }}</option>@endforeach</select></label>
        <label class="text-sm font-medium">Preferensi tamu<input class="field mt-2" name="preferences" value="{{ $guest->preferences }}" placeholder="Contoh: kamar non-smoking"></label>
        <button class="gold w-fit rounded-lg px-4 py-2 text-sm font-semibold">Simpan profil</button>
    </form>
    <p class="mt-4 text-sm text-slate-600">{{ $guest->reservations->filter(fn ($reservation) => $reservation->status === 'confirmed' && $reservation->check_out->lte(today()))->count() }} riwayat menginap · {{ $guest->reservations->count() }} reservasi</p>
</section>
<section class="mt-6 rounded-2xl border bg-white p-5 shadow-sm">
    <h2 class="font-semibold">Kirim promo atau ucapan via email</h2>
    <form method="POST" action="{{ route('admin.guests.message', $guest) }}" class="mt-4 grid gap-3">@csrf
        <input class="field" name="subject" placeholder="Subjek email" required>
        <textarea class="field" name="message" rows="4" placeholder="Isi penawaran personal untuk tamu" required></textarea>
        <button class="gold w-fit rounded-lg px-4 py-2 text-sm font-semibold">Kirim email</button>
    </form>
</section>
<section class="mt-6 overflow-hidden rounded-2xl border bg-white shadow-sm">
    <div class="p-5"><h2 class="font-semibold">Riwayat reservasi & menginap</h2></div>
    <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm"><thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Kode</th><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Check-in – check-out</th><th class="px-5 py-3">Total</th><th class="px-5 py-3">Status</th></tr></thead>
        <tbody class="divide-y">@forelse($guest->reservations as $reservation)<tr><td class="px-5 py-4"><a href="{{ route('admin.reservations.show', $reservation) }}" class="font-semibold text-amber-900 hover:underline">{{ $reservation->reservation_code }}</a></td><td class="px-5 py-4">{{ $reservation->room->name }}</td><td class="px-5 py-4">{{ $reservation->check_in->format('d/m/Y') }} – {{ $reservation->check_out->format('d/m/Y') }}</td><td class="px-5 py-4">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td><td class="px-5 py-4">{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$reservation->status] }}</td></tr>@empty<tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Tamu ini belum memiliki reservasi.</td></tr>@endforelse</tbody>
    </table></div>
</section>
<section class="mt-6 rounded-2xl border bg-white p-5"><h2 class="font-semibold">Feedback tamu</h2><div class="mt-3 space-y-3">@forelse($guest->feedbacks as $feedback)<article class="rounded-lg bg-slate-50 p-4"><p class="text-xs text-slate-500">{{ $feedback->type === 'complaint' ? 'Keluhan' : 'Survei' }} · {{ $feedback->created_at->format('d M Y') }} · {{ $feedback->status === 'new' ? 'Baru' : 'Ditindaklanjuti' }}</p><p class="mt-2">{{ $feedback->message }}</p></article>@empty<p class="text-sm text-slate-500">Belum ada feedback.</p>@endforelse</div></section>
@endsection
