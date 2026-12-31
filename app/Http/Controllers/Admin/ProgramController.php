<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $programs = Program::with('user')
            ->ordered()
            ->paginate(15);

        return view('admin.programs.index', compact('programs'));
    }

    public function create(): View
    {
        return view('admin.programs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'highlights' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'sort_order' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = (int) $request->input('sort_order', 0);
        $validated['highlights'] = $this->parseHighlights($request->input('highlights'));

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('programs', 'public');
        }

        Program::create($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program created successfully!');
    }

    public function edit(Program $program): View
    {
        return view('admin.programs.edit', compact('program'));
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'highlights' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'sort_order' => 'nullable|integer',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $validated['sort_order'] = (int) $request->input('sort_order', 0);
        $validated['highlights'] = $this->parseHighlights($request->input('highlights'));

        if ($request->hasFile('featured_image')) {
            if ($program->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($program->getRawOriginalFeaturedImage());
            }
            $validated['featured_image'] = $request->file('featured_image')->store('programs', 'public');
        } elseif ($request->boolean('remove_featured_image')) {
            if ($program->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($program->getRawOriginalFeaturedImage());
            }
            $validated['featured_image'] = null;
        } else {
            unset($validated['featured_image']);
        }

        $program->update($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program updated successfully!');
    }

    public function destroy(Program $program): RedirectResponse
    {
        if ($program->getRawOriginalFeaturedImage()) {
            Storage::disk('public')->delete($program->getRawOriginalFeaturedImage());
        }

        $program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program deleted successfully!');
    }

    /**
     * Convert a newline-separated textarea value into an array of highlights.
     */
    private function parseHighlights(?string $value): array
    {
        if (blank($value)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $value))));
    }
}
