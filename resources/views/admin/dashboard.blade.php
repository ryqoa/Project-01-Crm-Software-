@extends('admin.layout')
@section('title', 'Dashboard')
@section('heading', 'Ringkasan CRM')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
        @foreach([
            ['Total kamar', $totalRooms, 'Tipe kamar terdaftar'],
            ['Promo aktif', $activePromotions, 'Promo dalam periode berlaku'],
            ['Total reservasi', $totalReservations, 'Semua status'],
            ['Menunggu konfirmasi', $pendingReservations, 'Perlu ditindaklanjuti'],
            ['Dikonfirmasi', $confirmedReservations, 'Reservasi terkonfirmasi'],
            ['Total calon tamu', $totalGuests, 'Tamu unik berdasarkan email'],
        ] as [$label, $value, $hint])
            <article class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm font-medium text-slate-500">{{ $label }}</p>
                <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($value) }}</p>
                <p class="mt-2 text-xs text-slate-400">{{ $hint }}</p>
            </article>
        @endforeach
    </div>

    <div class="mt-6 grid gap-5 xl:grid-cols-5">
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-3">
            <div class="mb-4"><h2 class="font-semibold text-slate-900">Reservasi per Bulan</h2><p class="text-xs text-slate-500">Berdasarkan tanggal pemesanan tahun {{ now()->year }}</p></div>
            <div class="h-72"><canvas id="reservations-chart" aria-label="Grafik reservasi bulanan"></canvas></div>
        </section>
        <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm xl:col-span-2">
            <h2 class="font-semibold text-slate-900">Status Reservasi</h2><p class="text-xs text-slate-500">Ringkasan semua reservasi</p>
            <div class="mx-auto mt-4 h-64 max-w-sm"><canvas id="status-chart" aria-label="Grafik status reservasi"></canvas></div>
        </section>
    </div>

    <section class="mt-6 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-3 p-5">
            <div><h2 class="font-semibold text-slate-900">Aktivitas Reservasi Terbaru</h2><p class="mt-1 text-xs text-slate-500">Pemesanan yang paling baru masuk</p></div>
            <a href="{{ route('admin.reservations') }}" class="text-sm font-semibold text-amber-800 hover:text-amber-950">Lihat semua →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] text-left text-sm">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500"><tr><th class="px-5 py-3">Kode</th><th class="px-5 py-3">Nama tamu</th><th class="px-5 py-3">Tanggal reservasi</th><th class="px-5 py-3">Kamar</th><th class="px-5 py-3">Status</th></tr></thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($latestReservations as $reservation)
                    <tr class="hover:bg-slate-50">
                        <td class="px-5 py-4 font-semibold text-slate-800">{{ $reservation->reservation_code }}</td><td class="px-5 py-4">{{ $reservation->guest->full_name }}</td><td class="px-5 py-4">{{ $reservation->created_at->format('d M Y') }}</td><td class="px-5 py-4">{{ $reservation->room->name }}</td>
                        <td class="px-5 py-4"><span class="rounded-full px-2.5 py-1 text-xs font-medium {{ ['pending' => 'bg-amber-100 text-amber-800', 'confirmed' => 'bg-emerald-100 text-emerald-800', 'cancelled' => 'bg-rose-100 text-rose-800'][$reservation->status] }}">{{ ['pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi', 'cancelled' => 'Dibatalkan'][$reservation->status] }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">Belum ada reservasi.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const monthLabels = @json($monthlyLabels);
        const monthValues = @json($monthlyData);
        const statusLabels = @json($statusLabels);
        const statusValues = @json($statusData);
        new Chart(document.getElementById('reservations-chart'), {
            type: 'bar',
            data: { labels: monthLabels, datasets: [{ label: 'Reservasi', data: monthValues, backgroundColor: '#bd8b46', borderRadius: 6, maxBarThickness: 38 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
        });
        new Chart(document.getElementById('status-chart'), {
            type: 'doughnut',
            data: { labels: statusLabels, datasets: [{ data: statusValues, backgroundColor: ['#eab308', '#10b981', '#f43f5e'], borderWidth: 0 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    </script>
@endpush
