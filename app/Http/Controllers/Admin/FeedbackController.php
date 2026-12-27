<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuestFeedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    public function index(): View
    {
        return view('admin.feedback.index', [
            'feedbacks' => GuestFeedback::with('guest')->latest()->paginate(20),
        ]);
    }

    public function resolve(GuestFeedback $feedback): RedirectResponse
    {
        $feedback->update(['status' => 'resolved']);

        return back()->with('success', 'Masukan ditandai sudah ditindaklanjuti.');
    }
}
