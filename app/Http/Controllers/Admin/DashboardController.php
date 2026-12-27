<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use App\Models\Promotion;
use App\Models\Reservation;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $reservationsThisYear = Reservation::whereYear('created_at', now()->year)
            ->get(['created_at']);
        $monthlyCounts = array_fill(1, 12, 0);

        foreach ($reservationsThisYear as $reservation) {
            $month = (int) $reservation->created_at->format('n');
            $monthlyCounts[$month]++;
        }

        $statusCounts = Reservation::query()
            ->select('status')
            ->get()
            ->countBy('status');

        $latestReservations = Reservation::with(['guest', 'room'])
            ->latest()
            ->take(8)
            ->get();

        return view('admin.dashboard', [
            'totalRooms' => Room::count(),
            'activePromotions' => Promotion::where('is_active', true)
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->count(),
            'totalReservations' => Reservation::count(),
            'pendingReservations' => Reservation::where('status', 'pending')->count(),
            'confirmedReservations' => Reservation::where('status', 'confirmed')->count(),
            'totalGuests' => Guest::count(),
            'latestReservations' => $latestReservations,
            'monthlyLabels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
            'monthlyData' => array_values($monthlyCounts),
            'statusLabels' => ['Menunggu', 'Dikonfirmasi', 'Dibatalkan'],
            'statusData' => [
                $statusCounts->get('pending', 0),
                $statusCounts->get('confirmed', 0),
                $statusCounts->get('cancelled', 0),
            ],
        ]);
    }
}
