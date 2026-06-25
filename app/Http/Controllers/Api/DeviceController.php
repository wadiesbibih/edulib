<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DeviceToken;
use Illuminate\Http\Request;

class DeviceController extends Controller
{
    /**
     * Register or update a device FCM token.
     */
    public function register(Request $request)
    {
        $request->validate([
            'token'    => 'required|string',
            'platform' => 'required|in:android,ios',
        ]);

        DeviceToken::updateOrCreate(
            ['token' => $request->token],
            [
                'user_id'  => $request->user()->id,
                'platform' => $request->platform,
            ]
        );

        return response()->json(['message' => 'Device registered']);
    }
}
