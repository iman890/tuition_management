<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    /** Show feedback submission form (student only) */
    public function create()
    {
        $user = Auth::user();

        return view('feedback.create', [
            'email' => $user->email,
        ]);
    }

    /** Store student feedback */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'min:10'],
        ], [
            'message.required' => 'Please enter your feedback message.',
            'message.min' => 'Feedback message must be at least 10 characters.',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Thank you! Your feedback has been submitted.');
    }

    /** Staff review all feedback */
    public function review()
    {
        $feedbacks = Feedback::with('user')->latest()->get();

        return view('feedback.review', compact('feedbacks'));
    }

    /** Delete feedback entry (staff only) */
    public function destroy($id)
    {
        $feedback = Feedback::findOrFail($id);
        $feedback->delete();

        return redirect()->route('feedback.review')
            ->with('success', 'Feedback deleted successfully.');
    }
}
