<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\TokenHelper;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PresenceQrController extends Controller
{
    public function show()
    {
        // Generate encrypted payload (only the encrypted string)
        $encryptedPayload = TokenHelper::generateEncryptedPayload();

        // Make QR from that unreadable encrypted string
        $qrSvg = QrCode::format('svg')->size(300)->generate($encryptedPayload);

        return view('presence.qr', [
            'qrSvg' => $qrSvg,
            'encryptedPayload' => $encryptedPayload,
        ]);
    }
}
