<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::with('user')->latest()->paginate(15);

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Product::categories();

        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'category' => 'required|string|in:' . implode(',', array_keys(Product::categories())),
            'sku' => 'nullable|string|max:100',
            'stock' => 'nullable|integer|min:0',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_featured' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);
        $validated['price'] = (float) $validated['price'];
        $validated['sale_price'] = $validated['sale_price'] ? (float) $validated['sale_price'] : null;
        $validated['stock'] = (int) $request->input('stock', 0);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('products/featured', 'public');
        }

        $product = Product::create($validated);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $i => $image) {
                $product->images()->create([
                    'path' => $image->store('products/gallery', 'public'),
                    'sort_order' => $i,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully!');
    }
    public function edit(Product $product): View
    {
        $categories = Product::categories();

        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0',
            'category' => 'required|string|in:' . implode(',', array_keys(Product::categories())),
            'sku' => 'nullable|string|max:100',
            'stock' => 'nullable|integer|min:0',
            'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'images' => 'nullable|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_featured' => 'nullable|boolean',
            'is_published' => 'nullable|boolean',
        ]);

        if ($product->name !== $validated['name']) {
            $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(5);
        }

        $validated['price'] = (float) $validated['price'];
        $validated['sale_price'] = $validated['sale_price'] ? (float) $validated['sale_price'] : null;
        $validated['stock'] = (int) $request->input('stock', 0);
        $validated['is_featured'] = $request->boolean('is_featured');
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('featured_image')) {
            if ($product->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($product->getRawOriginalFeaturedImage());
            }
            $validated['featured_image'] = $request->file('featured_image')->store('products/featured', 'public');
        } elseif ($request->boolean('remove_featured_image')) {
            if ($product->getRawOriginalFeaturedImage()) {
                Storage::disk('public')->delete($product->getRawOriginalFeaturedImage());
            }
            $validated['featured_image'] = null;
        } else {
            unset($validated['featured_image']);
        }

        $product->update($validated);

        if ($request->has('remove_images')) {
            foreach ((array) $request->input('remove_images') as $imageId) {
                $image = $product->images()->find($imageId);
                if ($image) {
                    Storage::disk('public')->delete($image->path);
                    $image->delete();
                }
            }
        }

        if ($request->hasFile('images')) {
            $sort = (int) ($product->images()->max('sort_order') ?? -1);
            foreach ($request->file('images') as $image) {
                $sort++;
                $product->images()->create([
                    'path' => $image->store('products/gallery', 'public'),
                    'sort_order' => $sort,
                ]);
            }
        }

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully!');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->getRawOriginalFeaturedImage()) {
            Storage::disk('public')->delete($product->getRawOriginalFeaturedImage());
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully!');
    }
}