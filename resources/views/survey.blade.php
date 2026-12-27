@extends('layouts.app')
@section('title', 'Survei & Masukan')
@section('content')
<section class="mx-auto max-w-2xl px-5 py-14">
    <h1 class="text-3xl font-semibold">Survei & Masukan Tamu</h1>
    <p class="mt-2 text-slate-600">Ceritakan pengalaman Anda agar layanan kami semakin baik.</p>
    @if($errors->any())<div class="mt-5 rounded-lg bg-red-50 p-4 text-red-800">{{ $errors->first() }}</div>@endif
    <form method="POST" action="{{ route('survey.store') }}" class="mt-6 space-y-4 rounded-xl border bg-white p-6">
        @csrf
        <label class="block text-sm font-medium">Email saat reservasi<input class="field mt-2" type="email" name="email" value="{{ old('email') }}" required></label>
        <label class="block text-sm font-medium">Jenis masukan<select class="field mt-2" name="type"><option value="survey">Survei kepuasan</option><option value="complaint">Keluhan</option></select></label>
        <label class="block text-sm font-medium">Nilai layanan (1–5)<select class="field mt-2" name="rating"><option value="">Pilih nilai</option>@foreach(range(1, 5) as $rating)<option value="{{ $rating }}">{{ $rating }}</option>@endforeach</select></label>
        <label class="block text-sm font-medium">Masukan<textarea class="field mt-2" name="message" rows="5" required>{{ old('message') }}</textarea></label>
        <button class="gold rounded-lg px-5 py-3 font-semibold">Kirim masukan</button>
    </form>
</section>
@endsection
