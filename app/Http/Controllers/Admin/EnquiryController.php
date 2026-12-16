<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\TrafficEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnquiryController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->string('tab')->toString() === 'whatsapp' ? 'whatsapp' : 'forms';

        $query = Enquiry::query()->latest();
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $enquiries = $query->paginate(20)->withQueryString();

        $waQuery = TrafficEvent::query()
            ->with('project:id,slug,title')
            ->where('event_type', 'whatsapp_click')
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        $whatsappLeads = $waQuery->paginate(25)->withQueryString();

        $waBase = TrafficEvent::query()->where('event_type', 'whatsapp_click');
        $counts = [
            'all' => Enquiry::count(),
            'new' => Enquiry::where('status', 'new')->count(),
            'read' => Enquiry::where('status', 'read')->count(),
            'replied' => Enquiry::where('status', 'replied')->count(),
            'whatsapp' => (clone $waBase)->count(),
            'whatsapp_unique' => (clone $waBase)->distinct('visitor_hash')->count('visitor_hash'),
            'whatsapp_today' => (clone $waBase)->where('created_at', '>=', now()->startOfDay())->count(),
            'whatsapp_mobile' => (clone $waBase)->where('device_type', 'mobile')->count(),
        ];

        return view('admin.enquiries.index', compact('enquiries', 'whatsappLeads', 'counts', 'tab'));
    }

    public function update(Request $request, Enquiry $enquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:new,read,replied,archived'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $enquiry->update($validated);

        return back()->with('success', 'Enquiry updated.');
    }

    public function destroy(Enquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return back()->with('success', 'Enquiry deleted.');
    }

    public function destroyWhatsapp(TrafficEvent $event): RedirectResponse
    {
        if ($event->event_type === 'whatsapp_click') {
            $event->delete();
        }

        return back()->with('success', 'WhatsApp lead entry removed.');
    }
}
