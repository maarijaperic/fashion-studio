<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Designer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CollectionController extends Controller
{
    /**
     * Display a listing of the resource (Public).
     */
    public function index(): View
    {
        $collections = Collection::with(['designer', 'products'])
            ->where('is_published', true)
            ->orderBy('launch_date', 'desc')
            ->paginate(12);
        
        return view('collections.index', compact('collections'));
    }

    /**
     * Display a listing of the resource (Admin).
     */
    public function adminIndex(): View
    {
        $collections = Collection::with('designer')->paginate(10);
        return view('admin.collections.index', compact('collections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $designers = Designer::where('is_active', true)->get();
        return view('admin.collections.create', compact('designers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'designer_id' => 'required|exists:designers,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'season' => 'nullable|string|max:255',
            'year' => 'required|integer|min:2020|max:2030',
            'theme' => 'nullable|string|max:255',
            'cover_image' => 'nullable|string',
            'is_published' => 'boolean',
            'launch_date' => 'nullable|date',
        ]);

        Collection::create($validated);

        return redirect()->route('admin.collections.index')
            ->with('success', 'Collection created successfully.');
    }

    /**
     * Display the specified resource (Public).
     */
    public function show(Collection $collection): View
    {
        $collection->load(['designer', 'products']);
        return view('collections.show', compact('collection'));
    }

    /**
     * Display products in a collection (Public).
     */
    public function products(Collection $collection): View
    {
        $collection->load(['designer', 'products']);
        $products = $collection->products()->where('is_available', true)->paginate(12);
        
        return view('collections.products', compact('collection', 'products'));
    }

    /**
     * Display the specified resource (Admin).
     */
    public function adminShow(Collection $collection): View
    {
        $collection->load(['designer', 'products']);
        return view('admin.collections.show', compact('collection'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Collection $collection): View
    {
        $designers = Designer::where('is_active', true)->get();
        return view('admin.collections.edit', compact('collection', 'designers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Collection $collection): RedirectResponse
    {
        $validated = $request->validate([
            'designer_id' => 'required|exists:designers,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'season' => 'nullable|string|max:255',
            'year' => 'required|integer|min:2020|max:2030',
            'theme' => 'nullable|string|max:255',
            'cover_image' => 'nullable|string',
            'is_published' => 'boolean',
            'launch_date' => 'nullable|date',
        ]);

        $collection->update($validated);

        return redirect()->route('admin.collections.index')
            ->with('success', 'Collection updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Collection $collection): RedirectResponse
    {
        $collection->delete();

        return redirect()->route('admin.collections.index')
            ->with('success', 'Collection deleted successfully.');
    }
}
