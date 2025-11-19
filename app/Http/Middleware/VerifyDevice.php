<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;

class VerifyDevice
{
    public function handle(Request $request, Closure $next)
    {
        $deviceId = $request->header('X-Device-ID') ?? $request->query('device_id');
        $registerKey = strtoupper($request->header('X-Register-Key') ?? $request->query('register_key'));

        if (!$deviceId || !$registerKey) {
            return response()->json(['error' => 'Missing device credentials'], 400);
        }

        $user = User::where('register_key', $registerKey)->first();

        if (!$user || $user->device_id !== $deviceId) {
            return response()->json(['error' => 'Unauthorized device'], 403);
        }

        $request->merge(['user' => $user]);
        return $next($request);
    }
}
