<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class AlaricCalendarController extends Controller
{
    public function index(): JsonResponse
    {
        $url = config('services.alaric.calendar_url');
        $user = config('services.alaric.calendar_user');
        $pass = config('services.alaric.calendar_pass');
        $propertyId = config('services.alaric.property_id', 'VBRH');

        if (!$url || !$user || !$pass) {
            return response()->json(['dates' => [], 'configured' => false]);
        }

        $data = Cache::remember("alaric_calendar_{$propertyId}", 300, function () use ($url, $user, $pass) {
            try {
                $response = Http::withBasicAuth($user, $pass)
                    ->timeout(8)
                    ->get($url);

                if ($response->successful()) {
                    return $response->json() ?? [];
                }
            } catch (\Throwable) {
                // Return empty on transient network failure
            }

            return [];
        });

        return response()->json([
            'dates' => $data,
            'configured' => true,
        ]);
    }
}
