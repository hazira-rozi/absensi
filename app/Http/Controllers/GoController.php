<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Helpers\TokenHelper;
use Carbon\Carbon;

class GoController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->query('data');

        if (!$data) {
            return response("❌ Missing encrypted data.", 400);
        }

        // Decrypt the data to get real URL
        $decryptedUrl = TokenHelper::decrypt($data);

        if (!$decryptedUrl || !TokenHelper::validateUrl($decryptedUrl)) {
            return response("⛔ Token expired or invalid.", 403);
        }

        // Redirect user to actual /presence URL with decrypted token
        return redirect($decryptedUrl);
    }
}
