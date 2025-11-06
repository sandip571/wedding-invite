<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guest;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class InviteController extends Controller
{
    // जब कोई QR code scan करे → form दिखाओ
    public function showForm(Request $request)
    {
        // अगर user ने पहले ही form भरा है
        if ($request->cookie('wedding_form_filled')) {
            return redirect()->route('invite.card');
        }

        return view('invite.form');
    }

    // जब guest form submit करे
    public function submitForm(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
        ]);

        $ip = $request->ip();
        $device = $request->header('User-Agent');

        Guest::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'ip_address' => $ip,
            'device_info' => $device,
        ]);

        // 30 दिन के लिए cookie लगाओ (दोबारा form न दिखे)
        return redirect()->route('invite.card')
            ->cookie('wedding_form_filled', true, 60 * 24 * 30);
    }

    // Wedding card दिखाना
    public function showCard()
    {
        return view('invite.card');
    }

    // QR Code दिखाना (सभी के लिए same)
    public function showQr()
    {
        $url = url('/');
        $qr = QrCode::size(250)->generate($url);
        return view('invite.qr', compact('qr'));
    }
}
