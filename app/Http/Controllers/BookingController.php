<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    // 1. බුකින් පෝරමය (Form) පෙන්වීම
    public function create()
    {
        return view('bookings.create');
    }

    // 2. බුකින් ලැයිස්තුව (Table) පෙන්වීම
    public function index()
    {
        $bookings = Booking::all();
        return view('bookings.index', compact('bookings'));
    }

    // 3. බුකින් එකක් Database එකට සේව් කිරීම (පිරිසිදු POST රික්වෙස්ට් එකක් පමණි)
    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required',
            'phone_number' => 'required',
            'vehicle_number' => 'required',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'amount' => 'required|numeric',
        ]);

        $booking = new Booking();
        $booking->full_name = $request->full_name;
        $booking->phone_number = $request->phone_number;
        $booking->vehicle_number = $request->vehicle_number;
        $booking->booking_date = $request->booking_date;
        $booking->booking_time = $request->booking_time;
        $booking->price = $request->amount; // ඔයාගේ DB එකේ Column එක price නිසා
        $booking->payment_status = 'Pay Later';
        $booking->save();

        return redirect()->route('bookings.index')->with('success', 'Booking completed successfully!');
    }

    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    public function update(Request $request, Booking $booking)
    {
        $booking->update($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully!');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted!');
    }
}