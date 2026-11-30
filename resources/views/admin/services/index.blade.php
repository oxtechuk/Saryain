@extends('layouts.admin')

@section('title', 'Services')
@section('header', 'Dynamic Services / Categories')

@section('content')
    <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-6 mb-6 max-w-5xl">
        <h2 class="text-sm font-semibold text-slate-900 mb-4">Add New Service</h2>
        <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @csrf
            <div>
                <label class="block text-xs text-slate-500 mb-1">Slug *</label>
                <input type="text" name="slug" required placeholder="e.g. solar, electrical" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Icon *</label>
                <select name="icon" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
                    @foreach(['sun', 'bolt', 'tools', 'panel', 'layers', 'gear', 'shield'] as $ic)
                        <option value="{{ $ic }}">{{ ucfirst($ic) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Sort Order</label>
                <input type="number" name="sort_order" value="0" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Title (EN) *</label>
                <input type="text" name="title_en" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Title (AR)</label>
                <input type="text" dir="rtl" name="title_ar" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Image Upload</label>
                <input type="file" name="image_file" accept="image/*" class="w-full text-xs text-slate-700 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:bg-slate-100 file:text-slate-900">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs text-slate-500 mb-1">Description (EN) *</label>
                <input type="text" name="description_en" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
            </div>
            <div>
                <label class="block text-xs text-slate-500 mb-1">Description (AR)</label>
                <input type="text" dir="rtl" name="description_ar" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-sm text-slate-900">
            </div>
            <div class="md:col-span-3 flex items-center justify-between pt-2">
                <label class="flex items-center gap-2 text-xs text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded bg-slate-50 border-slate-300 text-emerald-500"> Active on Frontend
                </label>
                <button type="submit" class="px-5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs">+ Add Service</button>
            </div>
        </form>
    </div>

    <div class="space-y-4 max-w-5xl">
        @foreach($services as $svc)
            <form method="POST" action="{{ route('admin.services.update', $svc) }}" enctype="multipart/form-data"
                  class="bg-white shadow-sm border border-slate-200 rounded-xl p-5 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                @csrf @method('PUT')
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Slug: <strong class="text-emerald-600">{{ $svc->slug }}</strong></label>
                    <select name="icon" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                        @foreach(['sun', 'bolt', 'tools', 'panel', 'layers', 'gear', 'shield'] as $ic)
                            <option value="{{ $ic }}" @selected($svc->icon === $ic)>{{ ucfirst($ic) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Title (EN)</label>
                    <input type="text" name="title_en" value="{{ $svc->title['en'] ?? '' }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Title (AR)</label>
                    <input type="text" dir="rtl" name="title_ar" value="{{ $svc->title['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div>
                    <label class="block text-[11px] text-slate-500 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ $svc->sort_order }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] text-slate-500 mb-1">Description (EN)</label>
                    <input type="text" name="description_en" value="{{ $svc->description['en'] ?? '' }}" required class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] text-slate-500 mb-1">Description (AR)</label>
                    <input type="text" dir="rtl" name="description_ar" value="{{ $svc->description['ar'] ?? '' }}" class="w-full px-3 py-2 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-[11px] text-slate-500 mb-1">Image URL or Upload New</label>
                    <div class="flex gap-2 items-center">
                        <input type="text" name="image_url" value="{{ $svc->image }}" class="flex-1 px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                        <input type="file" name="image_file" accept="image/*" class="w-36 text-[11px] text-slate-500">
                    </div>
                </div>
                <div class="md:col-span-2 flex items-center justify-between">
                    <label class="flex items-center gap-2 text-xs text-slate-700">
                        <input type="checkbox" name="is_active" value="1" @checked($svc->is_active) class="rounded bg-slate-50 border-slate-300 text-emerald-500"> Active
                    </label>
                    <div class="flex gap-3">
                        <button type="submit" class="px-4 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-xs">Save</button>
                    </div>
                </div>
            </form>
        @endforeach
    </div>
@endsection

