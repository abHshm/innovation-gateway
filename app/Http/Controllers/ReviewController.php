<?php

namespace App\Http\Controllers;

use App\Models\Idea;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function store(Request $request, Idea $idea)
    {
        $data = $request->validate([
            'decision' => 'required|in:under_review,needs_revision,approved,rejected',
            'score' => 'nullable|integer|min:1|max:10',
            'comment' => 'nullable|string|max:2000',
        ]);

        if (in_array($data['decision'], ['needs_revision', 'rejected']) && blank($data['comment'] ?? null)) {
            return back()->withErrors(['comment' => __('Please explain your decision in a comment.')])->withInput();
        }

        $idea->reviews()->create($data + ['reviewer_id' => $request->user()->id]);
        $idea->update(['status' => $data['decision']]);

        return back()->with('success', __('Review saved.'));
    }
}
