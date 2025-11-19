<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeviceController extends Controller
{
    public function register(Request $request)
    {
        $user = Auth::user();
        $deviceId = $request->query('device');

        if (!$deviceId) {
            return response()->json(['error' => 'Device ID missing'], 400);
        }

        $user->device_id = $deviceId;
        $user->save();

        return response()->json(['success' => true, 'message' => 'Device registered successfully']);
    }
}
