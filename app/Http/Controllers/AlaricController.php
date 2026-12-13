<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class AlaricController extends Controller
{
    /**
     * Proxy and cache Alaric live calendar prices & allotment for VBRH.
     * Avoids exposing Basic Auth credentials in client-side JS and prevents CORS issues.
     */
    public function calendar(): JsonResponse
    {
        $propertyId = config('services.alaric.property_id', 'VBRH');
        $calendarUrl = config('services.alaric.calendar_url', 'https://webapi-au.alaric.id/vbr/x/calendar/' . $propertyId);
        $username = config('services.alaric.calendar_user') ?: 'calendar';
        $password = config('services.alaric.calendar_pass') ?: 'g486dJ2wmW';

        $cacheKey = 'alaric_calendar_' . $propertyId;

        $data = Cache::remember($cacheKey, now()->addMinutes(5), function () use ($calendarUrl, $username, $password) {
            try {
                $response = Http::withBasicAuth($username, $password)
                    ->acceptJson()
                    ->timeout(8)
                    ->get($calendarUrl);

                if ($response->successful()) {
                    $json = $response->json();
                    if (is_array($json)) {
                        return [
                            'available' => true,
                            'dates' => $json,
                        ];
                    }
                }
            } catch (\Throwable $e) {
                report($e);
            }

            return [
                'available' => false,
                'dates' => [],
            ];
        });

        return response()->json([
            'success' => $data['available'],
            'property_id' => $propertyId,
            'dates' => $data['dates'],
        ]);
    }
}
