<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function create(): View
    {
        return view('survey');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:guests,email'],
            'type' => ['required', 'in:survey,complaint'],
            'rating' => ['nullable', 'integer', 'between:1,5'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        Guest::where('email', strtolower($data['email']))->firstOrFail()->feedbacks()->create([
            'type' => $data['type'],
            'rating' => $data['rating'] ?? null,
            'message' => $data['message'],
        ]);

        return back()->with('success', 'Terima kasih. Masukan Anda sudah kami catat.');
    }
}
