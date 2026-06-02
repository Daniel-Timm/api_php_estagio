<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StationController extends Controller
{
    public function index(){
        $stations  = \App\Models\Station::all();
        return response()->json($stations);
    }

    public function store (Request $request){
        $station = new \App\Models\Station();

        $station->name = $request->input('name');
        $station->location = $request->input('location');


        if($request->has('status')){
            
            $station->status = $request->input('status');

        }
        $station->save();


        

        return response()->json($station, 201);


    }
}
