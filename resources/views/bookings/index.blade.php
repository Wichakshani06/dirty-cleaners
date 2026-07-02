<x-app-layout>
    <h2 class="text-3xl font-bold mb-6">Booking Management</h2>
    <div class="min-h-screen py-12 bg-slate-950">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="relative p-1 rounded-2xl bg-gradient-to-r from-blue-500 to-purple-600 shadow-2xl">
                <div class="bg-slate-900 rounded-xl p-8 text-white">
                    
                    <h2 class="text-3xl font-extrabold mb-8 text-center text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">
                        Make a New Booking
                    </h2>
                    
                    <form action="{{ route('bookings.store') }}" method="POST" class="space-y-6">
                        @csrf
                        
                        <div>
                            <label class="block mb-2 font-semibold text-slate-300">Full Name</label>
                            <input type="text" name="full_name" placeholder="John Doe" 
                                class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Phone Number</label>
                                <input type="text" name="phone_number" placeholder="07XXXXXXXX" 
                                    class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                            </div>
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Vehicle Number</label>
                                <input type="text" name="vehicle_number" placeholder="WP-CAX-XXXX" 
                                    class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-blue-500 outline-none transition" required>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Booking Date</label>
                                <input type="date" name="booking_date" 
                                    class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-purple-500 outline-none transition" required>
                            </div>
                            <div>
                                <label class="block mb-2 font-semibold text-slate-300">Booking Time</label>
                                <input type="time" name="booking_time" 
                                    class="w-full bg-slate-800 border border-slate-700 rounded-lg p-3 text-white focus:ring-2 focus:ring-purple-500 outline-none transition" required>
                            </div>
                        </div>
                    

<!-- මුදල ඇතුළත් කිරීමට (දැනටමත් ඇත්නම් මේක අවශ්‍ය නැත) -->
<div class="mb-3">
    <label for="amount" class="form-label fw-bold">Service Amount (LKR)</label>
    <input type="number" class="form-control" id="amount" name="amount" placeholder="4500.00" required>
</div>

<!-- PayHere Testing Form -->
<form method="POST" action="https://sandbox.payhere.lk/pay/checkout">   
    @csrf 
    
    <!-- PayHere Sandbox Merchant ID (දැනට මේකම පාවිච්චි කරන්න) -->
    <input type="hidden" name="merchant_id" value="1211149"> 
    
    <!-- පේමන්ට් එක කලාට පස්සේ ආපහු එන්න ඕන URL එක -->
    <input type="hidden" name="return_url" value="{{ url('/bookings/success') }}">
    <input type="hidden" name="cancel_url" value="{{ url('/bookings/success') }}">
    <input type="hidden" name="notify_url" value="{{ url('/api/payment/notify') }}">  
    
    <!-- Booking Details -->
    <input type="hidden" name="order_id" value="BK{{ time() }}"> 
    <input type="hidden" name="items" value="Vehicle Service Payment">
    <input type="hidden" name="currency" value="LKR">
    <input type="hidden" name="amount" value="5000.00"> <!-- ගෙවන්න ඕන ගාණ -->
    
    <!-- Customer Details (PayHere එකට මේ ටික අනිවාර්යයි, නැත්නම් රීඩිරෙක්ට් වෙන්නේ නැහැ) -->
    <input type="hidden" name="first_name" value="Saman">
    <input type="hidden" name="last_name" value="Kumara">
    <input type="hidden" name="email" value="saman@gmail.com">
    <input type="hidden" name="phone" value="0771234567">
    <input type="hidden" name="address" value="No 12, Galle Road">
    <input type="hidden" name="city" value="Colombo">
    <input type="hidden" name="country" value="Sri Lanka">
    
    <!-- Submit Button -->
    <button type="submit" class="btn btn-success" style="background-color: #198754; color: white; border: none; padding: 12px 24px; border-radius: 5px; font-weight: bold; cursor: pointer; margin-top: 15px; width: 100%;">
        Comfirm Booking
    </button>

</form>

                       
                      <h2 class="text-3xl font-bold mb-6">Bookings Table</h2>
        
        <div class="bg-slate-900 rounded-lg overflow-hidden border border-slate-700">
            <table class="w-full text-left">
                <thead class="bg-yellow-600 text-black font-bold">
                    <tr>
                        <th class="p-4">Customer</th>
                        <th class="p-4">Vehicle</th>
                        <th class="p-4">Date</th>
                        <th class="p-4">Time</th>
                        <th class="p-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700">
                    @foreach($bookings as $booking)
                    <tr>
                        <td class="p-4">{{ $booking->full_name }}</td>
                        <td class="p-4">{{ $booking->vehicle_number }}</td>
                        <td class="p-4">{{ $booking->booking_date }}</td>
                        <td class="text-white">
                            {{ \Carbon\Carbon::parse($booking->booking_time)->format('h:i A') }}</td>
                        <td class="p-4 flex justify-center gap-2">
                            <a href="{{ route('bookings.edit', $booking->id) }}" class="bg-blue-500 px-3 py-1 rounded text-sm hover:bg-blue-600">Edit</a>
                            
                            <form action="{{ route('bookings.destroy', $booking->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="bg-red-500 px-3 py-1 rounded text-sm hover:bg-red-600" onclick="return confirm('Are you sure?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    
                </div>
            </div>
        </div>
    </div>
   <script type="text/javascript" src="https://www.payhere.lk/lib/payhere.js"></script>

<script>
    // PayHere සැටින්ග්ස් ටික ලෑස්ති කරගන්නවා
    payhere.onCompleted = function onCompleted(orderId) {
        console.log("Payment completed. OrderID:" + orderId);
        // පේමන්ට් එක සාර්ථක වුනාම අපේ සාර්ථක පේජ් එකට රීඩිරෙක්ට් කරනවා
        window.location.href = "{{ url('/bookings') }}"; 
    };

    payhere.onDismissed = function onDismissed() {
        console.log("Payment dismissed");
    };

    payhere.onError = function onError(error) {
        console.log("Error:" + error);
    };

    // බටන් එක ක්ලික් කරාම පේමන්ට් පේජ් එක ඕපන් කරන ෆන්ක්ෂන් එක
    function startPayHerePayment() {
        // Form එකේ තියෙන ඩේටා ටික ගන්නවා
        var customerName = document.querySelector('input[name="customer_name"]').value || "Ishara";
        var phone = document.querySelector('input[name="phone"]').value || "0771234567";
        var amount = document.querySelector('input[name="amount"]').value || "4500.00";

        var payment = {
            "sandbox": true, // Testing නිසා මේක true වෙන්න ඕනේ
            "merchant_id": "1211149", // PayHere Sandbox Merchant ID
            "return_url": "{{ url('/bookings') }}", 
            "cancel_url": "{{ url('/bookings') }}",
            "notify_url": "{{ url('/api/payment/notify') }}",
            "order_id": "BK" + Math.floor(Date.now() / 1000),
            "items": "Vehicle Service Booking",
            "amount": amount,
            "currency": "LKR",
            "first_name": customerName,
            "last_name": "",
            "email": "customer@email.com",
            "phone": phone,
            "address": "Colombo",
            "city": "Colombo",
            "country": "Sri Lanka"
        };

        // PayHere Payment Window එක ඕපන් කරනවා
        payhere.startPayment(payment);
    }
    

document.getElementById('bookingForm').addEventListener('submit', function(e) {
    // ඔයාගේ Dropdown එකේ name එක 'payment_method' ද කියලා චෙක් කරගන්න
    var paymentMethod = document.querySelector('select[name="payment_method"]').value; 

    if (paymentMethod === "Pay Now / Advance") {
        // "Pay Now" නම් කෙලින්ම PayHere Sandbox එකට රීඩිරෙක්ට් කරනවා
        this.action = "https://sandbox.payhere.lk/pay/checkout";
    } else {
        // "Pay Later" නම් ඔයාගේ සාමාන්‍ය Controller Route එකට (DB Save කරන්න) යවනවා
        this.action = "/bookings/store"; 
    }
});



</script>
</x-app-layout>