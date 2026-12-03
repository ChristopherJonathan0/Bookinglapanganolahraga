<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Lapangan;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::all();
        return view('booking.index', compact('bookings'));
    }

    public function create()
    {
        return view('booking.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'lapangan_id' => 'required', 
            'tanggal_booking' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
        ]);
            $lapangans = Lapangan::findOrFail($request->lapangan_id);
            $detik_mulai   = strtotime($request->jam_mulai);
            $detik_selesai = strtotime($request->jam_selesai);
            $durasi_jam    = ($detik_selesai - $detik_mulai) / 3600;
            if ($durasi_jam <= 0) {
                return back()->withErrors(['jam_selesai' => 'Jam selesai harus lebih besar dari jam mulai.']);
            }

            $total_harga = $durasi_jam * $lapangans->harga_per_jam;
            
        Booking::create([
            'user_id' => $request->user_id,
            'lapangan_id' => $request->lapangan_id, 
            'tanggal_booking' => $request->tanggal_booking,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'status_booking' => 'Disewa', 
            'total_harga' => $total_harga,
        ]);
     
        $lapangan = \App\Models\Lapangan::find($request->lapangan_id);
        if ($lapangan) {
            $lapangan->update(['status' => 'BOOKED']);
        }

        return redirect('/')->with('success', 'Booking berhasil!');
    }
    public function show($id)
    {
        $booking = Booking::findOrFail($id);
        return view('booking.show', compact('booking'));
    }

    public function edit($id)
    {
        $booking = Booking::findOrFail($id);
        return view('booking.edit', compact('booking'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'tanggal_booking' => 'required|max:255',
            'jam_mulai' => 'required|max:255',
            'jam_selesai' => 'required|max:255',
            'total_harga' => 'required|max:255',
            'status_booking' => 'required|max:255',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update($validated);

        return redirect()->route('booking.index');
    }

    public function destroy($id)
    {
        Booking::findOrFail($id)->delete();

        return redirect()->route('booking.index');
    }
}