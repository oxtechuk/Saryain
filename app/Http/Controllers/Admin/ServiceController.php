<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = ServiceItem::query()->orderBy('sort_order')->orderBy('id')->get();
        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => ['required', 'string', 'max:60', 'unique:services,slug'],
            'icon' => ['required', 'string', 'max:40'],
            'title_en' => ['required', 'string', 'max:150'],
            'title_ar' => ['nullable', 'string', 'max:150'],
            'description_en' => ['required', 'string', 'max:500'],
            'description_ar' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $image = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file')->store('services', 'public');
        }

        ServiceItem::create([
            'slug' => Str::slug($validated['slug']),
            'icon' => $validated['icon'],
            'title' => ['en' => $validated['title_en'], 'ar' => $validated['title_ar'] ?: $validated['title_en']],
            'description' => ['en' => $validated['description_en'], 'ar' => $validated['description_ar'] ?: $validated['description_en']],
            'image' => $image,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return back()->with('success', 'Service created successfully.');
    }

    public function update(Request $request, ServiceItem $service): RedirectResponse
    {
        $validated = $request->validate([
            'icon' => ['required', 'string', 'max:40'],
            'title_en' => ['required', 'string', 'max:150'],
            'title_ar' => ['nullable', 'string', 'max:150'],
            'description_en' => ['required', 'string', 'max:500'],
            'description_ar' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:5120'],
            'image_url' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer'],
        ]);

        $image = $validated['image_url'] ?? $service->image;
        if ($request->hasFile('image_file')) {
            $image = $request->file('image_file')->store('services', 'public');
        }

        $service->update([
            'icon' => $validated['icon'],
            'title' => ['en' => $validated['title_en'], 'ar' => $validated['title_ar'] ?: $validated['title_en']],
            'description' => ['en' => $validated['description_en'], 'ar' => $validated['description_ar'] ?: $validated['description_en']],
            'image' => $image,
            'sort_order' => $validated['sort_order'] ?? 0,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Service updated.');
    }

    public function destroy(ServiceItem $service): RedirectResponse
    {
        $service->delete();
        return back()->with('success', 'Service deleted.');
    }
}
