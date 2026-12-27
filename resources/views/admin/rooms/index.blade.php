@extends('admin.layout')
@section('title', 'Manajemen Kamar')
@section('heading', 'Manajemen Kamar')

@section('content')
    @include('admin.rooms._form', ['room' => null])
    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="p-5"><h2 class="font-semibold">Daftar kamar</h2><p class="mt-1 text-xs text-slate-500">Kamar aktif ditampilkan pada katalog publik.</p></div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase text-slate-500"><tr><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Harga/malam</th><th class="px-5 py-3">Kapasitas</th><th class="px-5 py-3">Unit</th><th class="px-5 py-3">Status</th><th class="px-5 py-3">Aksi</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($rooms as $room)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4"><div class="font-semibold">{{ $room->name }}</div><div class="mt-1 max-w-xs truncate text-xs text-slate-500">{{ $room->description }}</div></td>
                        <td class="whitespace-nowrap px-5 py-4">Rp {{ number_format($room->price_per_night, 0, ',', '.') }}</td>
                        <td class="px-5 py-4">{{ $room->capacity }} orang</td><td class="px-5 py-4">{{ $room->quantity }}</td>
                        <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs {{ $room->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-600' }}">{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="px-5 py-4"><div class="flex flex-wrap gap-2">
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="rounded-md border px-3 py-1.5 text-xs hover:bg-slate-100">Edit</a>
                            <form method="POST" action="{{ route('admin.rooms.status', $room) }}">@csrf @method('PATCH')<button class="rounded-md border px-3 py-1.5 text-xs hover:bg-slate-100">{{ $room->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button></form>
                            <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Hapus kamar ini? Kamar yang memiliki reservasi tidak dapat dihapus.')">@csrf @method('DELETE')<button class="rounded-md border border-rose-200 px-3 py-1.5 text-xs text-rose-700 hover:bg-rose-50">Hapus</button></form>
                        </div></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-5 py-10 text-center text-slate-500">Belum ada kamar.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-5">{{ $rooms->links() }}</div>
    </section>
@endsection
