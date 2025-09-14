<?php

namespace App\Http\Controllers;

use App\Models\Designer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class DesignerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        $designers = Designer::with('collections')->paginate(10);
        return view('admin.designers.index', compact('designers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.designers.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:designers,email',
            'bio' => 'nullable|string',
            'specialty' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'instagram' => 'nullable|string|max:255',
            'profile_image' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        Designer::create($validated);

        return redirect()->route('admin.designers.index')
            ->with('success', 'Designer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Designer $designer): View
    {
        $designer->load(['collections.products']);
        return view('admin.designers.show', compact('designer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Designer $designer): View
    {
        return view('admin.designers.edit', compact('designer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Designer $designer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:designers,email,' . $designer->id,
            'bio' => 'nullable|string',
            'specialty' => 'nullable|string|max:255',
            'website' => 'nullable|url',
            'instagram' => 'nullable|string|max:255',
            'profile_image' => 'nullable|url',
            'is_active' => 'boolean',
        ]);

        $designer->update($validated);

        return redirect()->route('admin.designers.index')
            ->with('success', 'Designer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Designer $designer): RedirectResponse
    {
        $designer->delete();

        return redirect()->route('admin.designers.index')
            ->with('success', 'Designer deleted successfully.');
    }
}
