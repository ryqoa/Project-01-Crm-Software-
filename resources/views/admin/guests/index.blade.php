@extends('admin.layout')
@section('title', 'Data Tamu')
@section('heading', 'Data Tamu')

@section('content')
    <form method="GET" action="{{ route('admin.guests') }}" class="mb-5 flex flex-wrap gap-3 rounded-2xl border border-slate-200 bg-white p-4">
        <input class="field min-w-[240px] flex-1" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari nama atau email tamu">
        <button class="rounded-lg bg-amber-800 px-5 py-2.5 text-sm font-semibold text-white hover:bg-amber-900">Cari tamu</button>
        <a href="{{ route('admin.guests') }}" class="rounded-lg border px-5 py-2.5 text-sm hover:bg-slate-50">Reset</a>
    </form>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Nama lengkap</th><th class="px-5 py-3">Email</th><th class="px-5 py-3">Profil</th><th class="px-5 py-3">Membership</th><th class="px-5 py-3">Menginap</th><th class="px-5 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($guests as $guest)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4 font-medium">{{ $guest->full_name }}</td><td class="px-5 py-4">{{ $guest->email }}</td><td class="px-5 py-4 capitalize">{{ $guest->guest_segment }}</td><td class="px-5 py-4">{{ $guest->membership_tier }}</td><td class="px-5 py-4">{{ $guest->stays_count }}</td>
                        <td class="px-5 py-4"><a href="{{ route('admin.guests.show', $guest) }}" class="rounded-md border px-3 py-1.5 text-xs hover:bg-slate-100">Detail riwayat</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Data tamu tidak ditemukan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-5">{{ $guests->links() }}</div>
    </section>
@endsection
