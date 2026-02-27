<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\EventQrToken;
use Illuminate\Support\Str;

class AdminQrController extends Controller
{
    /**
     * Generate QR token untuk event
     */
    public function generate($slug)
    {
        $event = Event::where('slug', $slug)->firstOrFail();

        // Hapus token lama agar tidak ada token kadaluarsa menumpuk
        EventQrToken::where('event_id', $event->id)->delete();

        // Generate token baru
        $token = Str::random(40);

        $qr = EventQrToken::create([
            'event_id'    => $event->id,
            'qr_token'    => $token,
            'expires_at'  => now()->addHour(1),
        ]);

        // Link untuk presensi
        $qrLink = url('/presensi/qr/' . $qr->qr_token);

        return view('admin.qr.show', [
            'event'   => $event,
            'qrLink'  => $qrLink,
            'expires' => $qr->expires_at
        ]);
    }
}
