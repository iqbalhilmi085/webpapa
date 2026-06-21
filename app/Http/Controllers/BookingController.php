<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Http;

class BookingController extends Controller
{
    public function store(Request $r)
    {
        $r->validate([
            'name' => 'required',
            'phone' => 'required',
            'event_date' => 'required|date',
            'location' => 'required',
        ]);

        Booking::create($r->all());

        // Fonnte API Integration
        if (env('FONNTE_TOKEN')) {
            Http::withHeaders([
                'Authorization' => env('FONNTE_TOKEN')
            ])->post('https://api.fonnte.com/send', [
                'target' => $r->phone,
                'message' => "Halo {$r->name}, Booking berhasil untuk tanggal {$r->event_date}. Tim kami akan segera menghubungi Anda."
            ]);
        }

        return back()->with('success', 'Permintaan booking Anda telah terkirim!');
    }
}
