@extends('layouts.app')
@section('title', 'Reservasi')
@section('content')
<section class="mx-auto max-w-3xl px-5 py-14">
    <h1 class="text-4xl font-semibold">Formulir Reservasi</h1>
    <p class="mt-3 text-slate-600">Masuk sebagai {{ auth()->user()->name }} ({{ auth()->user()->email }})</p>
    @if($errors->any())<div class="mt-6 rounded-lg bg-red-50 p-4 text-red-800"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="POST" action="{{ route('booking.store') }}" class="mt-7 space-y-5 rounded-xl border bg-white p-6">
        @csrf
        <label class="block text-sm font-semibold">Pilih kamar<select name="room_id" class="field mt-2" required><option value="">Pilih kamar</option>@foreach($rooms as $room)<option value="{{ $room->id }}" @selected(old('room_id', request('room_id')) == $room->id)>{{ $room->name }} — Rp {{ number_format($room->price_per_night, 0, ',', '.') }} / malam</option>@endforeach</select></label>
        <div class="grid gap-4 sm:grid-cols-2"><label class="text-sm font-semibold">Check-in<input type="date" name="check_in" min="{{ today()->format('Y-m-d') }}" value="{{ old('check_in') }}" class="field mt-2" required></label><label class="text-sm font-semibold">Check-out<input type="date" name="check_out" min="{{ today()->addDay()->format('Y-m-d') }}" value="{{ old('check_out') }}" class="field mt-2" required></label></div>
        <div class="grid gap-4 sm:grid-cols-2"><label class="text-sm font-semibold">Jumlah tamu<input type="number" name="guest_count" min="1" max="20" value="{{ old('guest_count', 2) }}" class="field mt-2" required></label><label class="text-sm font-semibold">Nomor telepon<input name="phone" value="{{ old('phone') }}" class="field mt-2" required></label></div>
        <fieldset><legend class="text-sm font-semibold">Profil tamu</legend><p class="mt-1 text-xs text-slate-500">Pilih kategori utama agar layanan dan promo lebih sesuai.</p><div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-4">@foreach(['anak' => 'Anak', 'dewasa' => 'Dewasa', 'keluarga' => 'Keluarga', 'lansia' => 'Lansia'] as $value => $label)<label class="cursor-pointer rounded-xl border p-3 text-center has-[:checked]:border-amber-700 has-[:checked]:bg-amber-50"><input class="sr-only" type="radio" name="guest_segment" value="{{ $value }}" @checked(old('guest_segment', 'dewasa') === $value)><img class="mx-auto h-16 w-16" src="{{ asset('images/guest-segments/'.$value.'.svg') }}" alt="Ilustrasi {{ strtolower($label) }}"><span class="mt-1 block text-sm font-medium">{{ $label }}</span></label>@endforeach</div></fieldset>
        <div class="grid gap-4 sm:grid-cols-2"><label class="text-sm font-semibold">Tanggal lahir (opsional)<input type="date" name="birthday" value="{{ old('birthday') }}" class="field mt-2"></label><label class="text-sm font-semibold">Preferensi menginap<input name="preferences" value="{{ old('preferences') }}" placeholder="Contoh: kamar non-smoking" class="field mt-2"></label></div>
        <label class="block text-sm font-semibold">Permintaan khusus<textarea name="special_request" rows="3" class="field mt-2">{{ old('special_request') }}</textarea></label>
        <p class="rounded-lg bg-amber-50 p-4 text-sm text-amber-900">Reservasi berstatus menunggu konfirmasi. Formulir ini bukan konfirmasi pembayaran.</p>
        <button class="gold w-full rounded-lg px-6 py-3 font-semibold">Kirim permintaan reservasi</button>
    </form>
</section>
@endsection
