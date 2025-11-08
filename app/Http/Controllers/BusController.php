<?php

namespace App\Http\Controllers;
use App\Models\Bus;

use Illuminate\Http\JsonResponse;
class BusController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Bus::all());
    }
}
