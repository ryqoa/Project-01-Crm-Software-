<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Room;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(): View
    {
        return view('booking', ['rooms' => Room::where('is_active', true)->get()]);
    }

    public function store(Request $request, BookingService $service): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'phone' => ['required', 'string', 'max:30'],
            'birthday' => ['nullable', 'date', 'before:today'],
            'preferences' => ['nullable', 'string', 'max:2000'],
            'guest_segment' => ['required', 'in:anak,dewasa,keluarga,lansia'],
            'check_in' => ['required', 'date', 'after_or_equal:today'],
            'check_out' => ['required', 'date', 'after:check_in'],
            'guest_count' => ['required', 'integer', 'min:1', 'max:20'],
            'special_request' => ['nullable', 'string', 'max:1000'],
        ]);
        $data['full_name'] = $request->user()->name;
        $data['email'] = $request->user()->email;

        $reservation = $service->create($data);

        return redirect()->route('booking.success', $reservation->reservation_code);
    }

    public function success(string $code): View
    {
        $reservation = Reservation::with(['guest', 'room'])
            ->where('reservation_code', $code)
            ->firstOrFail();

        return view('success', compact('reservation'));
    }
}
