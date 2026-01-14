<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    /**
     * Display a listing of events for admin.
     */
    public function index()
    {
        $events = Event::with(['kategori', 'tikets'])->get();

        return view('pages.admin.events', compact('events'));
    }

    /**
     * Display the specified event.
     */
    public function show(Event $event)
    {
        // Load the event with its relationships
        $event->load(['kategori', 'tikets']);

        return view('events.show', [
            'event' => $event,
        ]);
    }
}