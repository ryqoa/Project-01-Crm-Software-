@extends('admin.layout')
@section('title', 'Manajemen Promo')
@section('heading', 'Manajemen Promo & Paket')

@section('content')
    @include('admin.promotions._form', ['promotion' => null])
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="p-5"><h2 class="font-semibold">Daftar promo</h2></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Promo</th><th class="px-5 py-3">Diskon</th><th class="px-5 py-3">Periode</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($promotions as $promotion)
                    @php($inPeriod = $promotion->start_date->isPast() && $promotion->end_date->endOfDay()->isFuture())
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4"><div class="font-semibold">{{ $promotion->title }}</div><div class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $promotion->description }}</div></td>
                        <td class="px-5 py-4">{{ $promotion->discount_percent }}%</td>
                        <td class="whitespace-nowrap px-5 py-4">{{ $promotion->start_date->format('d M Y') }} – {{ $promotion->end_date->format('d M Y') }}</td>
                        <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs {{ $promotion->is_active && $inPeriod ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $promotion->is_active ? ($inPeriod ? 'Aktif' : 'Di luar periode') : 'Nonaktif' }}</span></td>
                        <td class="px-5 py-4"><div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.promotions.edit', $promotion) }}" class="rounded-md border px-3 py-1.5 text-xs hover:bg-slate-100">Edit</a>
                            <form method="POST" action="{{ route('admin.promotions.status', $promotion) }}">@csrf @method('PATCH')<button class="rounded-md border px-3 py-1.5 text-xs hover:bg-slate-100">{{ $promotion->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                            <form method="POST" action="{{ route('admin.promotions.destroy', $promotion) }}" onsubmit="return confirm('Hapus promo ini?')">@csrf @method('DELETE')<button class="rounded-md border border-rose-200 px-3 py-1.5 text-xs text-rose-700 hover:bg-rose-50">Hapus</button></form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada promo.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-5">{{ $promotions->links() }}</div>
    </section>
@endsection
