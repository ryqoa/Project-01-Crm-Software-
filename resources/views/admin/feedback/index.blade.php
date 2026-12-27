@extends('admin.layout')
@section('title', 'Feedback Tamu')
@section('heading', 'Survei & Keluhan Tamu')
@section('content')
<section class="overflow-hidden rounded-2xl border bg-white">
    <div class="overflow-x-auto"><table class="w-full min-w-[760px] text-left text-sm">
        <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Tamu</th><th class="px-5 py-3">Jenis</th><th class="px-5 py-3">Nilai</th><th class="px-5 py-3">Masukan</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Aksi</th></tr></thead>
        <tbody class="divide-y">@forelse($feedbacks as $feedback)<tr><td class="px-5 py-4"><a class="font-semibold text-amber-900" href="{{ route('admin.guests.show', $feedback->guest) }}">{{ $feedback->guest->full_name }}</a><p class="text-xs text-slate-500">{{ $feedback->guest->email }}</p></td><td class="px-5 py-4">{{ $feedback->type === 'complaint' ? 'Keluhan' : 'Survei' }}</td><td class="px-5 py-4">{{ $feedback->rating ?? '—' }}</td><td class="max-w-sm px-5 py-4">{{ $feedback->message }}</td><td class="px-5 py-4">{{ $feedback->status === 'new' ? 'Baru' : 'Ditindaklanjuti' }}</td><td class="px-5 py-4">@if($feedback->status === 'new')<form method="POST" action="{{ route('admin.feedback.resolve', $feedback) }}">@csrf @method('PATCH')<button class="rounded border px-3 py-2 text-xs">Tandai selesai</button></form>@endif</td></tr>@empty<tr><td colspan="6" class="p-8 text-center text-slate-500">Belum ada masukan.</td></tr>@endforelse</tbody>
    </table></div><div class="p-5">{{ $feedbacks->links() }}</div>
</section>
@endsection
