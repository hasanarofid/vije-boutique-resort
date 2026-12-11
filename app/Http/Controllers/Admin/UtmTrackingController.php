<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingClickLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class UtmTrackingController extends Controller
{
    public function index(Request $request): Response
    {
        $sourceFilter = $request->string('utm_source')->trim()->toString();

        $query = BookingClickLog::query()->latest();
        if ($sourceFilter !== '') {
            $query->where('utm_source', $sourceFilter);
        }

        $logs = $query->paginate(20)->withQueryString();

        $summary = BookingClickLog::query()
            ->selectRaw("COALESCE(NULLIF(utm_source, ''), 'Direct / Organic') as source_label, COUNT(*) as total")
            ->groupBy('source_label')
            ->orderByDesc('total')
            ->limit(6)
            ->get();

        return Inertia::render('Admin/UtmTracking/Index', [
            'logs' => $logs,
            'summary' => $summary,
            'totalClicks' => BookingClickLog::count(),
            'filters' => [
                'utm_source' => $sourceFilter,
            ],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'utm_source' => 'nullable|string|max:150',
            'utm_medium' => 'nullable|string|max:150',
            'utm_campaign' => 'nullable|string|max:150',
            'utm_content' => 'nullable|string|max:150',
            'utm_term' => 'nullable|string|max:150',
            'gclid' => 'nullable|string|max:255',
            'fbclid' => 'nullable|string|max:255',
            'source_page' => 'nullable|string|max:150',
            'room_name' => 'nullable|string|max:150',
            'check_in' => 'nullable|date',
            'check_out' => 'nullable|date',
            'guests_count' => 'nullable|integer|min:1|max:20',
            'target_url' => 'nullable|string|max:2000',
        ]);

        BookingClickLog::create([
            ...$validated,
            'ip_address' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 500),
        ]);

        return response()->json(['ok' => true], 201);
    }
}
