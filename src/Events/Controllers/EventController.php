<?php

namespace Modules\Events\Controllers;

use App\Http\Controllers\Controller;
use Modules\Events\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Events\Models\EventSpeaker;

class EventController extends Controller
{
    public function index(): JsonResponse
    {
        $events = Event::with('speakers')->orderBy('event_date', 'asc')->get();
        
        return response()->json([
            'success' => true,
            'data' => $events
        ]);
    }

    public function show($identifier): JsonResponse
    {
        $event = Event::with('speakers')
                      ->where('id', $identifier)
                      ->orWhere('slug', $identifier)
                      ->first();

        if (!$event) {
            return response()->json(['success' => false, 'message' => 'Event not found.'], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $event
        ]);
    }

    public function addSpeaker(Request $request, $eventId): JsonResponse
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'short_description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',            
            'social_links' => 'nullable', 
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('speakers', 'public');
            // Store as a full URL so frontend doesn't have to guess the port
            $validatedData['image_url'] = asset('storage/' . $path);
        }

        // If using FormData, social_links comes in as a string, we must decode it
        if ($request->has('social_links') && is_string($request->social_links)) {
            $validatedData['social_links'] = json_decode($request->social_links, true);
        }

        $event = Event::findOrFail($eventId);
        $speaker = $event->speakers()->create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Speaker added successfully!',
            'data' => $speaker
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
            'location' => 'nullable|string|max:255',
            'meeting_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'status' => 'nullable|string|in:upcoming,ongoing,completed',
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('events', 'public');
            // FIX: Using asset() ensures the frontend gets http://localhost:8000/storage/...
            $validatedData['image_url'] = asset('storage/' . $path);
        }

        $event = Event::create($validatedData);

        return response()->json([
            'success' => true,
            'message' => 'Event created successfully!',
            'data' => $event
        ]);
    }
}