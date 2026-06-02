<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SensorReadingController extends Controller
{
    public function store(Request $request)
    {
        $reading = new \App\Models\SensorReading();

        $reading->station_id = $request->input('station_id');
        $reading->ph = $request->input('ph');
        $reading->turbidity = $request->input('turbidity');
        $reading->chlorine = $request->input('chlorine');
        
        if ($request->has('reading_at')) {
            $reading->reading_at = $request->input('reading_at');
        } else {
            $reading->reading_at = now();
        }

        $reading->save();

        return response()->json($reading, 201);
    }
   public function index()
{
    $readings = \App\Models\SensorReading::all();
    
    return response()->json($readings);
}
}