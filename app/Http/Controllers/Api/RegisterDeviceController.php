<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class RegisterDeviceController extends Controller
{
    public function register(Request $request)
    {
        $request->validate([
            'register_key' => 'required|string|size:8',
            'device_id'    => 'required|string|max:255',
            'device_name'  => 'nullable|string|max:255',
        ]);

        $user = User::where('register_key', strtoupper($request->register_key))->first();

        if (!$user) {
            return response()->json(['error' => 'Invalid registration key'], 404);
        }

        if ($user->device_id && $user->device_id !== $request->device_id) {
            return response()->json(['error' => 'Already registered to another device'], 403);
        }

        $user->update([
            'device_id'   => $request->device_id,
            'device_name' => $request->device_name,
        ]);

        return response()->json([
            'message' => 'Device successfully registered',
            'user'    => $user,
        ]);
    }
}
