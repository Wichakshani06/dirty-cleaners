<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PaymentController extends Controller
{
    public function index()
    {
        // 1. පේමන්ට් කරන්න ඉතිරි වී ඇති බුකින් ලැයිස්තුව
        $pendingBookings = Booking::whereIn('payment_status', ['Pending', 'Pay Later'])->get();

        // 2. අද දවසේ සිදුකල සාර්ථක පේමන්ට් (Daily Payments)
        $dailyPayments = Booking::where('payment_status', 'Paid')
            ->whereDate('updated_at', Carbon::today())
            ->get();

        // 3. අද දවසේ මුළු ආදායම (Total Income Today)
        $dailyTotal = $dailyPayments->sum('price');

        // 4. මුළු පේමන්ට් ඉතිහාසය (All Payment History)
        $paymentHistory = Booking::where('payment_status', 'Paid')
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('payments.index', compact('pendingBookings', 'dailyPayments', 'dailyTotal', 'paymentHistory'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'required|exists:bookings,id',
            'card_number' => 'required',
            'expiry_date' => 'required',
            'cvv' => 'required',
        ]);

        // බුකින් එක Paid ලෙස අප්ඩේට් කිරීම
        $booking = Booking::find($request->booking_id);
        $booking->payment_status = 'Paid';
        // (මචං ඔයාගේ DB එකේ card_number columns දැනට නැත්නම් error එකක් එන නිසා මම මේක සරලව status එක විතරක් Paid කරනවා, columns තිබේ නම් මෙතනට ඒවා සේව් කරන්න පුළුවන්)
        $booking->save();

        return redirect()->route('payments.index')->with('success', 'Card Payment Processed Successfully! LKR ' . number_format($booking->price, 2) . ' Received.');
    }
}