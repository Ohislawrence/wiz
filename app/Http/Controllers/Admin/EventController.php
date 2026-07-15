<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::with('user')
            ->latest()
            ->paginate(15);

        return view('admin.events.index', compact('events'));
    }

    public function create(): View
    {
        return view('admin.events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|in:' . implode(',', array_keys(Event::categories())),
            'location' => 'nullable|string|max:255',
            'event_type' => 'required|string|in:' . implode(',', array_keys(Event::eventTypes())),
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'registration_link' => 'nullable|url|max:500',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['user_id'] = auth()->id();

        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('events', 'public');
            $validated['featured_image'] = $path;
        }

        Event::create($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully!');
    }

    public function edit(Event $event): View
    {
        return view('admin.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category' => 'required|string|in:' . implode(',', array_keys(Event::categories())),
            'location' => 'nullable|string|max:255',
            'event_type' => 'required|string|in:' . implode(',', array_keys(Event::eventTypes())),
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'registration_link' => 'nullable|url|max:500',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('featured_image')) {
            if ($event->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($event->getRawOriginalFeaturedImage());
            }
            $path = $request->file('featured_image')->store('events', 'public');
            $validated['featured_image'] = $path;
        } elseif ($request->boolean('remove_featured_image')) {
            if ($event->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($event->getRawOriginalFeaturedImage());
            }
            $validated['featured_image'] = null;
        } else {
            unset($validated['featured_image']);
        }

        $event->update($validated);

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully!');
    }

    public function destroy(Event $event): RedirectResponse
    {
        if ($event->getRawOriginalFeaturedImage()) {
            Storage::disk('public')->delete($event->getRawOriginalFeaturedImage());
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully!');
    }
}
