<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index()
    {
        return view('events.index', [
            'upcoming' => Event::withCount('attendees')->where('starts_at', '>=', now())->orderBy('starts_at')->get(),
            'past' => Event::where('starts_at', '<', now())->orderByDesc('starts_at')->take(5)->get(),
        ]);
    }

    public function show(Request $request, Event $event)
    {
        $event->loadCount('attendees');
        $registered = $event->attendees()->where('users.id', $request->user()->id)->exists();

        return view('events.show', compact('event', 'registered'));
    }

    public function create() { return view('events.form', ['event' => new Event]); }

    public function store(Request $request)
    {
        $event = Event::create($this->validated($request) + ['created_by' => $request->user()->id]);

        return redirect()->route('events.show', $event)->with('success', __('Event created.'));
    }

    public function edit(Event $event) { return view('events.form', compact('event')); }

    public function update(Request $request, Event $event)
    {
        $event->update($this->validated($request));

        return redirect()->route('events.show', $event)->with('success', __('Event updated.'));
    }

    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')->with('success', __('Event deleted.'));
    }

    public function register(Request $request, Event $event)
    {
        if ($event->starts_at->isPast()) {
            return back()->withErrors(['event' => __('This event has already taken place.')]);
        }
        if ($event->isFull()) {
            return back()->withErrors(['event' => __('This event is full.')]);
        }
        $event->attendees()->syncWithoutDetaching([$request->user()->id]);

        return back()->with('success', __('You are registered for this event.'));
    }

    public function unregister(Request $request, Event $event)
    {
        $event->attendees()->detach($request->user()->id);

        return back()->with('success', __('Your registration was cancelled.'));
    }

    public function attendees(Event $event)
    {
        return view('events.attendees', ['event' => $event, 'attendees' => $event->attendees()->get()]);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title_ar' => 'required|string|max:200',
            'title_en' => 'nullable|string|max:200',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'location' => 'nullable|string|max:200',
            'starts_at' => 'required|date',
            'capacity' => 'nullable|integer|min:1',
        ]);
    }
}
