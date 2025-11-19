<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\URL;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // install via composer require simplesoftwareio/simple-qrcode
use Illuminate\Http\Request;

class QRController extends Controller
{
    /**
     * Display dynamic QR code for attendance.
     */
    public function show(Request $request)
    {
        // Token key name
        $cacheKey = 'presence_qr_token';

        // If cache expired, generate a new token every 5 minutes
        $token = Cache::remember($cacheKey, now()->addMinutes(5), function () {
            // You can include timestamp or random salt
            return encrypt([
                'valid_until' => now()->addMinutes(5)->timestamp,
                'random' => bin2hex(random_bytes(8)),
            ]);
        });

        // Generate encrypted URL to be embedded in QR
        $url = URL::to('/presence') . '?token=' . urlencode($token);

        // Optionally, create QR code inline (SVG or base64 PNG)
        $qrCode = QrCode::size(250)->generate($url);

        return view('admin.qr.show', compact('url', 'qrCode'));
    }
}
