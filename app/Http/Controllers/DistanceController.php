<?php

namespace App\Http\Controllers;

use App\Http\Requests\DistanceCalculateRequest;
use Illuminate\Http\Request;

class DistanceController extends Controller
{
    public function index()
    {
        return view('distance.index');
    }
    public function calculate(DistanceCalculateRequest $request)
    {
        $lat1 = $request->lat1;
        $lon1 = $request->lon1;
        $lat2 = $request->lat2;
        $lon2 = $request->lon2;

        // Haversine Formula
        $earthRadius = 6371; // KM

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        $distance = $earthRadius * $c;

        return back()->withInput()->with('distance', round($distance, 2));
    }
}
