<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DistanceController extends Controller
{
    public function calculate(Request $request){
        $request->validate([
            'lat1' => 'required|numeric',
            'lng1' => 'required|numeric',
            'lat2' => 'required|numeric',
            'lng2' => 'required|numeric',
            'unit' => 'required|in:km,mi',
        ]);

        $lat1 = $request->lat1;
        $lng1 = $request->lng1;
        $lat2 = $request->lat2;
        $lng2 = $request->lng2;
        $unit = $request->unit ?? 'km';

        $distance = $this->getDistance($lat1, $lng1, $lat2, $lng2, $unit);

        return response()->json([
            'distance' => round($distance, 2),
            'unit' => $unit,
            'message' => "Distance between points:".round($distance, 2). "$unit"
        ]);
    }

    private function getDistance($lat1, $lon1, $lat2, $lon2, $unit='km') {
        $earthRadius = ($unit === 'mi') ? 3958.8:6371;

        $latFrom = deg2rad($lat1);
        $lonFrom = deg2rad($lon1);
        $latTo = deg2rad($lat2);
        $lonTo = deg2rad($lon2);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $a = sin($latDelta/2)**2 + cos($latFrom)* cos($latTo)* sin($lonDelta/2)**2;
        $c = 2*atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius*$c;
    }
}
