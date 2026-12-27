@extends('admin.layout')
@section('title', 'Data Reservasi')
@section('heading', 'Data Reservasi')

@section('content')
    <form method="GET" action="{{ route('admin.reservations') }}" class="mb-5 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 sm:grid-cols-2 lg:grid-cols-5">
        <label class="text-xs font-medium text-slate-600 lg:col-span-2">Cari kode reservasi<input class="field mt-1" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="HCR-..."></label>
        <label class="text-xs font-medium text-slate-600">Status<select class="field mt-1" name="status"><option value="">Semua status</option>@foreach(['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'] as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></label>
        <label class="text-xs font-medium text-slate-600">Dipesan dari<input class="field mt-1" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}"></label>
        <label class="text-xs font-medium text-slate-600">Dipesan sampai<input class="field mt-1" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}"></label>
        <div class="flex gap-2 lg:col-span-5"><button class="rounded-lg bg-amber-800 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-900">Terapkan filter</button><a href="{{ route('admin.reservations') }}" class="rounded-lg border px-4 py-2 text-sm hover:bg-slate-50">Reset</a></div>
    </form>

    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-4 py-3">Reservasi / Tanggal pesan</th><th class="px-4 py-3">Tamu</th><th class="px-4 py-3">Kamar</th><th class="px-4 py-3">Menginap</th><th class="px-4 py-3">Tamu</th><th class="px-4 py-3">Total</th><th class="px-4 py-3">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($reservations as $reservation)
                    <tr class="align-top hover:bg-slate-50">
                        <td class="px-4 py-4"><a class="font-semibold text-amber-900 hover:underline" href="{{ route('admin.reservations.show', $reservation) }}">{{ $reservation->reservation_code }}</a><div class="mt-1 text-xs text-slate-500">{{ $reservation->created_at->format('d/m/Y H:i') }}</div></td>
                        <td class="px-4 py-4"><div>{{ $reservation->guest->full_name }}</div><div class="mt-1 text-xs text-slate-500">{{ $reservation->guest->email }}<br>{{ $reservation->guest->phone }}</div></td>
                        <td class="px-4 py-4">{{ $reservation->room->name }}</td>
                        <td class="whitespace-nowrap px-4 py-4">{{ $reservation->check_in->format('d/m/Y') }}<br><span class="text-xs text-slate-500">s.d. {{ $reservation->check_out->format('d/m/Y') }}</span></td>
                        <td class="px-4 py-4">{{ $reservation->guest_count }}</td>
                        <td class="whitespace-nowrap px-4 py-4">Rp {{ number_format($reservation->total_price, 0, ',', '.') }}</td>
                        <td class="px-4 py-4"><form method="POST" action="{{ route('admin.reservations.update', $reservation) }}" class="flex gap-2">@csrf @method('PATCH')<select name="status" class="rounded-md border border-slate-300 px-2 py-1 text-xs">@foreach(['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'] as $value => $label)<option value="{{ $value }}" @selected($reservation->status === $value)>{{ $label }}</option>@endforeach</select><button class="rounded-md bg-slate-900 px-2.5 py-1 text-xs text-white hover:bg-slate-700">Simpan</button></form></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-5 py-10 text-center text-slate-500">Tidak ada reservasi yang cocok dengan filter.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-5">{{ $reservations->links() }}</div>
    </section>
@endsection
