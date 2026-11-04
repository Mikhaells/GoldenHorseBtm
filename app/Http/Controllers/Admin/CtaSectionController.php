<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CtaSection;
use Illuminate\Http\Request;

class CtaSectionController extends Controller
{
    public function index()
    {
        $ctaSections = CtaSection::latest()->paginate(15);
        return view('admin.cta-sections.index', compact('ctaSections'));
    }

    public function create()
    {
        return view('admin.cta-sections.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:500',
            'bg_color' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        CtaSection::create($validated);

        return redirect()->route('admin.cta-sections.index')
            ->with('success', 'CTA section created successfully.');
    }

    public function edit(CtaSection $ctaSection)
    {
        return view('admin.cta-sections.edit', compact('ctaSection'));
    }

    public function update(Request $request, CtaSection $ctaSection)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:255',
            'button_url' => 'nullable|string|max:500',
            'bg_color' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $ctaSection->update($validated);

        return redirect()->route('admin.cta-sections.index')
            ->with('success', 'CTA section updated successfully.');
    }

    public function destroy(CtaSection $ctaSection)
    {
        $ctaSection->delete();

        return redirect()->route('admin.cta-sections.index')
            ->with('success', 'CTA section deleted successfully.');
    }
}
