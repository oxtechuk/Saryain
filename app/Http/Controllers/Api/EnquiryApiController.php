<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\TrafficEvent;
use App\Services\MetaConversionsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnquiryApiController extends Controller
{
    public function store(Request $request, MetaConversionsService $metaCapi): JsonResponse
    {
        // Honeypot check: bots that fill hidden "_hp" or "website" field are silently ignored
        if ($request->filled('_hp') || $request->filled('website')) {
            return response()->json(['ok' => true, 'message' => 'Enquiry received.'], 201);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:180'],
            'service' => ['nullable', 'string', 'max:80'],
            'details' => ['nullable', 'string', 'max:5000'],
            'lang' => ['nullable', 'string', 'max:10'],
        ]);

        $enquiry = Enquiry::create([
            'name' => $validated['name'],
            'email' => $validated['email'] ?? '',
            'phone' => $validated['phone'],
            'service' => $validated['service'] ?? 'callback',
            'details' => $validated['details'] ?? '',
            'lang' => $validated['lang'] ?? 'en',
            'status' => 'new',
            'ip_address' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
        ]);

        TrafficEvent::create([
            'event_type' => 'enquiry',
            'path' => '/contact',
            'session_id' => $request->header('X-Session-Id', Str::uuid()->toString()),
            'visitor_hash' => hash('sha256', ($request->ip() ?? '0.0.0.0') . '|' . $request->userAgent()),
            'referrer' => $request->headers->get('referer'),
            'device_type' => $this->detectDevice((string) $request->userAgent()),
            'lang' => $enquiry->lang,
            'created_at' => now(),
        ]);

        $metaCapi->sendEvent(
            'Lead',
            [
                'email' => $enquiry->email,
                'phone' => $enquiry->phone,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ],
            [
                'content_name' => $enquiry->service,
                'language' => $enquiry->lang,
            ],
            $request->headers->get('referer')
        );

        return response()->json([
            'ok' => true,
            'id' => $enquiry->id,
            'message' => 'Enquiry received successfully.',
        ], 201);
    }

    protected function detectDevice(string $ua): string
    {
        $uaLower = strtolower($ua);
        if (str_contains($uaLower, 'ipad') || str_contains($uaLower, 'tablet')) {
            return 'tablet';
        }
        if (str_contains($uaLower, 'mobile') || str_contains($uaLower, 'android') || str_contains($uaLower, 'iphone')) {
            return 'mobile';
        }
        return 'desktop';
    }
}
