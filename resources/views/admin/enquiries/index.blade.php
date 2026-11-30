@extends('layouts.admin')

@section('title', 'Enquiries')
@section('header', 'Contact Enquiries Inbox')

@section('content')
    <div class="flex flex-wrap gap-2 mb-5 text-xs">
        <a href="{{ route('admin.enquiries.index') }}" class="px-3 py-1.5 rounded-lg {{ !request('status') ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
            All ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'new']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'new' ? 'bg-amber-500 text-slate-950 font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
            New ({{ $counts['new'] }})
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'read']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'read' ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
            Read ({{ $counts['read'] }})
        </a>
        <a href="{{ route('admin.enquiries.index', ['status' => 'replied']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'replied' ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
            Replied ({{ $counts['replied'] }})
        </a>
    </div>

    <div class="space-y-4">
        @forelse($enquiries as $enquiry)
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-5">
                <div class="flex flex-wrap items-start justify-between gap-4 mb-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="font-semibold text-slate-900">{{ $enquiry->name }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-slate-100 text-slate-700">{{ ucfirst($enquiry->service ?? 'general') }}</span>
                            <span class="text-xs px-2 py-0.5 rounded-full {{ $enquiry->status === 'new' ? 'bg-amber-500/20 text-amber-700' : 'bg-emerald-500/15 text-emerald-700' }}">
                                {{ ucfirst($enquiry->status) }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500 mt-1">
                            {{ $enquiry->email }} {{ $enquiry->phone ? 'â€¢ ' . $enquiry->phone : '' }} â€¢ {{ $enquiry->created_at->diffForHumans() }}
                        </div>
                    </div>
                    <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete enquiry?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-xs text-rose-600 hover:underline">Delete</button>
                    </form>
                </div>

                <p class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-3 mb-3">{{ $enquiry->details }}</p>

                <form method="POST" action="{{ route('admin.enquiries.update', $enquiry) }}" class="flex flex-wrap items-center gap-3">
                    @csrf @method('PATCH')
                    <select name="status" class="px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                        @foreach(['new', 'read', 'replied', 'archived'] as $st)
                            <option value="{{ $st }}" @selected($enquiry->status === $st)>{{ ucfirst($st) }}</option>
                        @endforeach
                    </select>
                    <input type="text" name="notes" value="{{ $enquiry->notes }}" placeholder="Internal admin notes..."
                           class="flex-1 min-w-[200px] px-3 py-1.5 rounded-lg bg-slate-50 border border-slate-300 text-xs text-slate-900">
                    <button type="submit" class="px-4 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs text-slate-700">Update</button>
                </form>
            </div>
        @empty
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-10 text-center text-slate-500 text-sm">
                No enquiries received yet.
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $enquiries->links() }}</div>
@endsection

