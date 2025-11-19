<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Presence;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PresenceController extends Controller
{
    public function record(Request $request)
    {
        $user = Auth::user();

        // Each mobile app should send unique device ID in header or query
        $deviceId = $request->header('X-Device-ID') ?? $request->query('device');

        if (!$user->device_id) {
            // Unregistered device — ask verification
            return response()->json([
                'status' => 'unverified',
                'message' => 'Perangkat belum terdaftar. Mohon konfirmasi kode verifikasi di admin.',
                'register_url' => url('/device/register?device=' . $deviceId),
            ], 401);
        }

        if ($user->device_id !== $deviceId) {
            return response()->json([
                'status' => 'mismatch',
                'message' => 'Perangkat ini tidak terdaftar untuk akun Anda.',
            ], 403);
        }

        // Registered device → record presence
        $today = Carbon::today();
        $presence = Presence::where('user_id', $user->id)
            ->whereDate('created_at', $today)
            ->first();

        if (!$presence) {
            // first scan → arrival
            Presence::create([
                'user_id' => $user->id,
                'status' => 'arrived',
                'time_in' => now(),
            ]);
            return response()->json(['status' => 'arrived', 'time' => now()]);
        } else {
            // update leave
            $presence->update([
                'status' => 'left',
                'time_out' => now(),
            ]);
            return response()->json(['status' => 'left', 'time' => now()]);
        }
    }
}
