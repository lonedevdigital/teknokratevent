<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventQrToken;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EventQrController extends Controller
{
    public function generate(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        // generate token random 40 char
        $token = Str::random(40);

        $qr = EventQrToken::create([
            'event_id' => $event->id,
            'qr_token' => $token,
            'expires_at' => now()->addHour(1), // expired 1 jam
        ]);

        return response()->json([
            'status' => true,
            'message' => 'QR berhasil dibuat',
            'qr_link' => url("/presensi/qr/" . $qr->qr_token),
            'expires_at' => $qr->expires_at
        ]);
    }
}

