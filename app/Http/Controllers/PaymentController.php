<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Http\Request;
// 💡 Auth Facade එක මෙතනට අනිවාර්යයෙන්ම එකතු කරන්න
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
public function index()
{
    // 1. Cashier වෙනුවෙන් මුළු ආදායම සහ සියලුම පේමන්ට් ගැනීම
    $totalEarnings = Payment::where('status', 'completed')->sum('amount');
    
    // 💡 මෙතනදී 'booking.user' නිසා error එකක් ආවොත්, නිකම්ම Payment::latest()->get() කරන්න
    $payments = Payment::with('booking')->latest()->get();

    // 2. හිස් Collection එකක් default දෙනවා (Error එකක් ඒම වැළැක්වීමට)
    $customerPendingBookings = collect(); 
    
    try {
        if (Auth::check()) {
            // 💡 දැනට 'user_id' නැති නිසා, Error එකක් නොදී බේරෙන්න try-catch එකක් ඇතුළේ රන් කරමු
            $customerPendingBookings = Booking::where('user_id', Auth::id())
                ->where('status', 'pending') 
                ->get();
        }
    } catch (\Exception $e) {
        // 🔄 ඉදිරියේදී ඔබේ bookings table එකට නිවැරදි column එක එකතු කරන තෙක්
        // දැනට crash නොවී හිස් ලැයිස්තුවක් පෙන්වීමට සලස්වා ඇත.
        $customerPendingBookings = collect();
    }

    return view('payments.index', compact('totalEarnings', 'payments', 'customerPendingBookings'));
}
    public function processOnlinePayment(Request $request, $bookingId)
    {
        $booking = Booking::findOrFail($bookingId);

        $amount = $booking->service_amount ?? $booking->amount ?? $booking->price ?? 0;

        Payment::create([
            'booking_id' => $booking->id,
            'payment_method' => 'Online',
            'amount' => $amount,
            'status' => 'completed',
            'transaction_id' => 'TXN-' . uniqid(),
        ]);

        return redirect()->back()->with('success', 'Payment completed successfully!');
    }
}