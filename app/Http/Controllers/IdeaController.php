<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Idea;
use Illuminate\Http\Request;

class IdeaController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $query = Idea::with(['user', 'category'])->latest();

        if (! $user->isStaff()) {
            $query->where('user_id', $user->id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->q.'%');
        }

        return view('ideas.index', [
            'ideas' => $query->paginate(10)->withQueryString(),
            'categories' => Category::all(),
        ]);
    }

    public function create()
    {
        return view('ideas.form', ['idea' => new Idea, 'categories' => Category::all()]);
    }

    public function store(Request $request)
    {
        $idea = $request->user()->ideas()->create($this->validated($request));

        return redirect()->route('ideas.show', $idea)->with('success', __('Your idea has been submitted.'));
    }

    public function show(Request $request, Idea $idea)
    {
        $this->ensureCanView($request, $idea);
        $idea->load(['user', 'category', 'reviews.reviewer', 'project']);

        return view('ideas.show', compact('idea'));
    }

    public function edit(Request $request, Idea $idea)
    {
        $this->ensureOwnerCanEdit($request, $idea);

        return view('ideas.form', ['idea' => $idea, 'categories' => Category::all()]);
    }

    public function update(Request $request, Idea $idea)
    {
        $this->ensureOwnerCanEdit($request, $idea);
        $data = $this->validated($request);
        // A revised idea goes back into the review queue.
        $data['status'] = 'submitted';
        $idea->update($data);

        return redirect()->route('ideas.show', $idea)->with('success', __('Your idea has been updated.'));
    }

    public function destroy(Request $request, Idea $idea)
    {
        $user = $request->user();
        abort_unless($user->isAdmin() || ($idea->user_id === $user->id && $idea->status === 'submitted'), 403);
        $idea->delete();

        return redirect()->route('ideas.index')->with('success', __('Idea deleted.'));
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:200',
            'category_id' => 'nullable|exists:categories,id',
            'summary' => 'required|string|max:500',
            'description' => 'required|string',
            'benefits' => 'nullable|string',
        ]);
    }

    private function ensureCanView(Request $request, Idea $idea): void
    {
        $user = $request->user();
        abort_unless($user->isStaff() || $idea->user_id === $user->id, 403);
    }

    private function ensureOwnerCanEdit(Request $request, Idea $idea): void
    {
        abort_unless($idea->user_id === $request->user()->id && $idea->isEditable(), 403);
    }
}
