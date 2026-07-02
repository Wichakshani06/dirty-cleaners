<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller

{
    // 1. Booking ලැයිස්තුව පෙන්වීම
    public function index()
    {
        $bookings = Booking::all();
        return view('bookings.index', compact('bookings'));
    }

    // 2. අලුත් බුකින් එකක් දැමීමේ පෝරමය පෙන්වීම
    public function create()
    {
        return view('bookings.create');
    }

    // 3. බුකින් එකක් සුරැකීම
 // ඔබේ Booking Model එක

public function store(Request $request)
{
    // 1. මුලින්ම Form එකෙන් එන දත්ත Validate කරලා Database එකේ සේව් කරගන්නවා
    $booking = new Booking();
   $booking->full_name = $request->full_name;
$booking->phone_number = $request->phone_number;
    $booking->vehicle_number = $request->vehicle_number;
    $booking->booking_date = $request->booking_date;
    $booking->booking_time = $request->booking_time;
   // $booking->amount = 4500.00; 
    $booking->price = $request->amount;
    
    // Payment Method එක අනුව status එක තීරණය කරනවා
    if ($request->payment_method === 'pay_now') {
        $booking->payment_status = 'Pending';
    } else {
        $booking->payment_status = 'Pay Later';
    }
    
    $booking->save();

    // 2. පාරිභෝගිකයා "Pay Now" තෝරලා තිබුනොත් ඔහුව PayHere එකට යවන්න දත්ත හදනවා
    if ($request->payment_method === 'pay_now') {
        $merchant_id = "YOUR_MERCHANT_ID"; // PayHere ID එක
        $merchant_secret = "YOUR_MERCHANT_SECRET"; 
        $order_id = $booking->id;
        $amount = number_format(4500.00, 2, '.', '');
        $currency = "LKR";
        
        // Security Hash එක සෑදීම
        $hash = strtoupper(md5($merchant_id . $order_id . $amount . $currency . strtoupper(md5($merchant_secret))));

        $payment_data = [
            'merchant_id' => $merchant_id,
            'return_url'  => url('/bookings/success'), 
            'cancel_url'  => url('/bookings/cancel'),  
            'notify_url'  => url('/api/payhere-notify'), 
            'order_id'    => $order_id,
            'items'       => 'Auto Care Service - ' . $booking->vehicle_number,
            'currency'    => $currency,
            'amount'      => $amount,
            'first_name'  => $booking->customer_name,
            'phone'       => $booking->phone,
            'hash'        => $hash
        ];

        // JavaScript එකට JSON response එකක් යවනවා PayHere Form එක හදන්න
        return response()->json([
            'payment_required' => true,
            'payment_data' => $payment_data
        ]);
    }

    // 3. පාරිභෝගිකයා "Pay Later" තේරුවොත් සාමාන්‍ය විදිහට Success Page එකට redirect කරනවා
  // store method එක කෙළවරේ තියෙන JSON response එක වෙනුවට මේක දාන්න:
return redirect('/bookings/success')->with('success', 'Booking completed successfully!');
}

    // 4. Edit කිරීම සඳහා පෝරමය
    public function edit(Booking $booking)
    {
        return view('bookings.edit', compact('booking'));
    }

    // 5. Update කිරීම
    public function update(Request $request, Booking $booking)
    {
        $booking->update($request->all());
        return redirect()->route('bookings.index')->with('success', 'Booking updated successfully!');
    }

    // 6. Delete කිරීම
    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('bookings.index')->with('success', 'Booking deleted!');
    }

  
}