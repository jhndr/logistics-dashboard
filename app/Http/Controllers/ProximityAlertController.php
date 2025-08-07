<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\ProximityLog;

class ProximityAlertController extends Controller
{
    public function checkProximity(Request $request)
    {
        try {
            // Call the Flask API
            $response = Http::timeout(30)->post('https://proximity-alerts-warehouse-deliveries.onrender.com/check_proximity', [
                'warehouse' => [14.5995, 120.9842], // static warehouse coords
                'delivery' => [(float)$request->lat, (float)$request->lng],
                'radius' => (int)($request->radius ?? 250)
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                // Check if the response has the expected structure
                if ($data && isset($data['within_range']) && isset($data['distance'])) {
                    // Log proximity check to DB
                    $log = ProximityLog::create([
                        'delivery_lat' => $request->lat,
                        'delivery_lng' => $request->lng,
                        'radius' => $request->radius ?? 250,
                        'distance' => $data['distance'],
                        'within_range' => $data['within_range'],
                    ]);

                    return view('dashboard.alerts', ['data' => $data]);
                }
            }
        } catch (\Exception $e) {
            // If API fails, calculate locally as fallback
        }

        // Fallback: Calculate proximity locally
        $data = $this->calculateProximityLocally($request);
        
        // Log proximity check to DB
        $log = ProximityLog::create([
            'delivery_lat' => $request->lat,
            'delivery_lng' => $request->lng,
            'radius' => $request->radius ?? 250,
            'distance' => $data['distance'],
            'within_range' => $data['within_range'],
        ]);

        return view('dashboard.alerts', ['data' => $data]);
    }

    private function calculateProximityLocally(Request $request)
    {
        $warehouseLat = 14.5995;
        $warehouseLng = 120.9842;
        $deliveryLat = (float)$request->lat;
        $deliveryLng = (float)$request->lng;
        $radius = (int)($request->radius ?? 250);

        // Calculate distance using Haversine formula
        $earthRadius = 6371000; // Earth's radius in meters
        
        $dLat = deg2rad($deliveryLat - $warehouseLat);
        $dLng = deg2rad($deliveryLng - $warehouseLng);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($warehouseLat)) * cos(deg2rad($deliveryLat)) *
             sin($dLng/2) * sin($dLng/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $earthRadius * $c;

        return [
            'distance' => round($distance, 2),
            'within_range' => $distance <= $radius,
            'source' => 'local_calculation'
        ];
    }

    public function showLogs()
    {
        $logs = ProximityLog::latest()->get();
        return view('dashboard.logs', ['logs' => $logs]);
    }
}