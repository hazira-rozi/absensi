<?php

namespace App\Helpers;

use Carbon\Carbon;

class TokenHelper
{
    private const KEY = '0123456789abcdef';
    private const IV  = '0123456789abcdef';
    private const EXPIRE_MINUTES = 5;

    public static function encrypt($plainText)
    {
        $key = self::KEY;
        $iv  = self::IV;

        $cipher = openssl_encrypt(
            $plainText,
            'AES-128-CBC',
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );

        return base64_encode($cipher);
    }

    public static function decrypt($encrypted)
    {
        $key = self::KEY;
        $iv  = self::IV;

        $decoded = base64_decode($encrypted, true);
        if ($decoded === false) return null;

        return openssl_decrypt(
            $decoded,
            'AES-128-CBC',
            $key,
            OPENSSL_RAW_DATA,
            $iv
        );
    }

    public static function generateEncryptedPayload()
    {
        $serverIp = getHostByName(getHostName());
        $token  = bin2hex(random_bytes(8));
        $expiry = Carbon::now()->addMinutes(self::EXPIRE_MINUTES)->timestamp;

        $plainUrl = "http://{$serverIp}/absensi/public/presence?token={$token}&expiry={$expiry}";
        return self::encrypt($plainUrl);
    }
}
