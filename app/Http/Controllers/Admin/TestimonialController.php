<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::with('user')
            ->ordered()
            ->paginate(15);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function updateVideo(Request $request): RedirectResponse
    {
        $request->validate([
            'video_url' => 'nullable|url|max:500',
        ]);

        Setting::set('testimonial_video_url', $request->input('video_url'));

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial video updated successfully!');
    }

    public function create(): View
    {
        return view('admin.testimonials.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'content' => 'required|string',
            'link' => 'nullable|url|max:500',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sort_order' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = (int) $request->input('sort_order', 0);

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('testimonials', 'public');
        }

        Testimonial::create($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial created successfully!');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.edit', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'nullable|string|max:255',
            'content' => 'required|string',
            'link' => 'nullable|url|max:500',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'sort_order' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = (int) $request->input('sort_order', 0);

        if ($request->hasFile('featured_image')) {
            if ($testimonial->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($testimonial->getRawOriginalFeaturedImage());
            }
            $validated['featured_image'] = $request->file('featured_image')->store('testimonials', 'public');
        } elseif ($request->boolean('remove_featured_image')) {
            if ($testimonial->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($testimonial->getRawOriginalFeaturedImage());
            }
            $validated['featured_image'] = null;
        } else {
            unset($validated['featured_image']);
        }

        $testimonial->update($validated);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial updated successfully!');
    }

    public function destroy(Testimonial $testimonial): RedirectResponse
    {
        if ($testimonial->getRawOriginalFeaturedImage()) {
            Storage::disk('public')->delete($testimonial->getRawOriginalFeaturedImage());
        }

        $testimonial->delete();

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial deleted successfully!');
    }
}
