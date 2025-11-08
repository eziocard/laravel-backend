<?php

namespace App\Http\Controllers;

use App\Models\BusStop;
use Illuminate\Http\JsonResponse;

class BusStopController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(BusStop::all());
    }
}
