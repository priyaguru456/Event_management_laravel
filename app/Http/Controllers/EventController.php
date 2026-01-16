<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    // Show create event form
    public function create()
    {
        return view('admin.create-event'); // create this Blade file
    }

    // Store new event
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'tickets_available' => 'required|integer|min:0',
        ]);

        Event::create($request->all());

        return redirect()->route('admin.dashboard')
            ->with('success', 'Event created successfully');
    }

    // Show edit form
    public function edit(Event $event)
    {
        return view('admin.edit-event', compact('event'));
    }

    // Update event
    public function update(Request $request, Event $event)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'event_date' => 'required|date',
            'tickets_available' => 'required|integer|min:0',
        ]);

        $event->update($request->all());

        return redirect()->route('admin.dashboard')
            ->with('success', 'Event updated successfully');
    }

    // Delete event
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Event deleted successfully');
    }
}
