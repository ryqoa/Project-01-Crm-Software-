<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;

class GuestController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
        ]);

        $query = Guest::withCount(['reservations as stays_count' => fn ($q) => $q
            ->where('status', 'confirmed')
            ->whereDate('check_out', '<=', today())])->latest();

        if (! empty($filters['search'])) {
            $term = $filters['search'];
            $query->where(function ($guestQuery) use ($term) {
                $guestQuery->where('full_name', 'like', '%'.$term.'%')
                    ->orWhere('email', 'like', '%'.$term.'%');
            });
        }

        return view('admin.guests.index', [
            'guests' => $query->paginate(15)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function show(Guest $guest): View
    {
        $guest->load(['reservations' => fn ($query) => $query->with('room')->latest(), 'feedbacks' => fn ($query) => $query->latest()]);

        return view('admin.guests.show', compact('guest'));
    }

    public function update(Request $request, Guest $guest): RedirectResponse
    {
        $guest->update($request->validate([
            'birthday' => ['nullable', 'date'],
            'membership_tier' => ['required', 'in:Classic,Silver,Gold,Platinum'],
            'preferences' => ['nullable', 'string', 'max:2000'],
        ]));

        return back()->with('success', 'Profil tamu berhasil diperbarui.');
    }

    public function sendMessage(Request $request, Guest $guest): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        Mail::raw($data['message'], function ($mail) use ($guest, $data) {
            $mail->to($guest->email, $guest->full_name)->subject($data['subject']);
        });

        return back()->with('success', 'Email penawaran berhasil dikirim.');
    }
}
