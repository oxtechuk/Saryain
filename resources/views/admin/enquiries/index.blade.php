@extends('layouts.admin')

@section('title', 'Leads & WhatsApp')
@section('header', 'Leads Inbox & WhatsApp Clicks (الاستفسارات وليدز الواتساب)')

@section('content')
    <!-- Main Channel Switcher: Contact Form vs WhatsApp Clicks -->
    <div class="flex flex-wrap items-center gap-2.5 mb-6 border-b border-slate-200 pb-3">
        <a href="{{ route('admin.enquiries.index', ['tab' => 'forms']) }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition {{ $tab === 'forms' ? 'bg-slate-900 text-white shadow-xs' : 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-50' }}">
            Contact Form Enquiries ({{ $counts['all'] }})
        </a>
        <a href="{{ route('admin.enquiries.index', ['tab' => 'whatsapp']) }}"
           class="px-4 py-2 rounded-lg text-xs font-semibold transition flex items-center gap-2 {{ $tab === 'whatsapp' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-white text-emerald-700 border border-emerald-200 hover:bg-emerald-50/50' }}">
            <span>WhatsApp Button Leads (ضغطات الواتساب)</span>
            <span class="px-2 py-0.5 rounded-full text-[11px] {{ $tab === 'whatsapp' ? 'bg-white/20 text-white' : 'bg-emerald-100 text-emerald-800' }}">{{ $counts['whatsapp'] }}</span>
        </a>
    </div>

    @if($tab === 'whatsapp')
        <!-- WhatsApp KPI Summary -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
            <div class="bg-white shadow-sm border border-emerald-200 rounded-xl p-4">
                <div class="text-xs text-slate-500">Total WhatsApp Clicks</div>
                <div class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($counts['whatsapp']) }}</div>
            </div>
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-4">
                <div class="text-xs text-slate-500">Unique WhatsApp Leads</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($counts['whatsapp_unique']) }}</div>
            </div>
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-4">
                <div class="text-xs text-slate-500">Today's Clicks</div>
                <div class="text-2xl font-bold text-slate-900 mt-1">{{ number_format($counts['whatsapp_today']) }}</div>
            </div>
            <div class="bg-white shadow-sm border border-slate-200 rounded-xl p-4">
                <div class="text-xs text-slate-500">From Mobile Phones</div>
                <div class="text-2xl font-bold text-sky-600 mt-1">{{ number_format($counts['whatsapp_mobile']) }}</div>
            </div>
        </div>

        <!-- WhatsApp Clicks Table -->
        <div class="bg-white shadow-sm border border-slate-200 rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                            <th class="py-3 px-4">Date &amp; Time</th>
                            <th class="py-3 px-4">Clicked From Page / Project</th>
                            <th class="py-3 px-4">Traffic Source / UTM</th>
                            <th class="py-3 px-4">Device, OS &amp; Browser</th>
                            <th class="py-3 px-4">Lang</th>
                            <th class="py-3 px-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse($whatsappLeads as $wa)
                            @php
                                $projName = $wa->project ? ($wa->project->title['en'] ?? $wa->project->slug) : null;
                                $refHost = $wa->referrer ? (parse_url($wa->referrer, PHP_URL_HOST) ?: $wa->referrer) : null;
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 px-4 whitespace-nowrap">
                                    <div class="font-medium text-slate-900">{{ $wa->created_at?->format('Y-m-d H:i') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $wa->created_at?->diffForHumans() }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    @if($projName)
                                        <a href="{{ url('/projects/' . $wa->project->slug) }}" target="_blank" class="font-semibold text-emerald-700 hover:underline">
                                            {{ $projName }} &nearr;
                                        </a>
                                        <div class="text-[11px] text-slate-400 truncate max-w-[260px]">{{ $wa->path }}</div>
                                    @else
                                        <a href="{{ url($wa->path) }}" target="_blank" class="font-medium text-slate-800 hover:underline">
                                            {{ $wa->path === '/' ? 'Home Page (/)' : $wa->path }} &nearr;
                                        </a>
                                    @endif
                                </td>
                                <td class="py-3 px-4">
                                    @if($wa->utm_source)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded bg-emerald-50 border border-emerald-200 text-emerald-700 font-medium">
                                            UTM: {{ $wa->utm_source }}{{ $wa->utm_medium ? ' / ' . $wa->utm_medium : '' }}{{ $wa->utm_campaign ? ' (' . $wa->utm_campaign . ')' : '' }}
                                        </span>
                                    @elseif($refHost)
                                        <span class="text-slate-700">{{ $refHost }}</span>
                                    @else
                                        <span class="text-slate-400">Direct</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 whitespace-nowrap text-slate-700">
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 font-medium">{{ ucfirst($wa->device_type ?? 'unknown') }}</span>
                                    <span class="text-slate-500 ml-1">{{ $wa->os ?? '-' }} &bull; {{ $wa->browser ?? '-' }}</span>
                                </td>
                                <td class="py-3 px-4 uppercase font-semibold text-slate-600">
                                    {{ $wa->lang ?: 'en' }}
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.enquiries.whatsapp.destroy', $wa) }}" onsubmit="return confirm('Remove this WhatsApp click entry?')" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-slate-500 text-sm">
                                    No WhatsApp clicks recorded yet. Every click on the floating WhatsApp button will appear here automatically.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-5">{{ $whatsappLeads->links() }}</div>
    @else
        <!-- Contact Form Filter Sub-Tabs -->
        <div class="flex flex-wrap gap-2 mb-5 text-xs">
            <a href="{{ route('admin.enquiries.index', ['tab' => 'forms']) }}" class="px-3 py-1.5 rounded-lg {{ !request('status') ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
                All ({{ $counts['all'] }})
            </a>
            <a href="{{ route('admin.enquiries.index', ['tab' => 'forms', 'status' => 'new']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'new' ? 'bg-amber-500 text-slate-950 font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
                New ({{ $counts['new'] }})
            </a>
            <a href="{{ route('admin.enquiries.index', ['tab' => 'forms', 'status' => 'read']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'read' ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
                Read ({{ $counts['read'] }})
            </a>
            <a href="{{ route('admin.enquiries.index', ['tab' => 'forms', 'status' => 'replied']) }}" class="px-3 py-1.5 rounded-lg {{ request('status') === 'replied' ? 'bg-emerald-600 text-white font-semibold' : 'bg-white shadow-sm text-slate-700 border border-slate-200' }}">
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
                                {{ $enquiry->email }} {{ $enquiry->phone ? '• ' . $enquiry->phone : '' }} • {{ $enquiry->created_at->diffForHumans() }}
                            </div>
                        </div>
                        <form method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete enquiry?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-rose-600 hover:underline">Delete</button>
                        </form>
                    </div>

                    @if($enquiry->details)
                        <p class="text-sm text-slate-700 bg-slate-50 border border-slate-200 rounded-lg p-3 mb-3">{{ $enquiry->details }}</p>
                    @endif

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
    @endif
@endsection
