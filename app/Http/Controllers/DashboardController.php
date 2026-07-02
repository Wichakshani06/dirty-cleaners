<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Vehicle;
use App\Models\Service;

class DashboardController extends Controller
{
    //
    public function index(){
        $data = [
            'booking' => Booking::count(),
            'vehicle' => Vehicle::count(),
            'services' => Service::count(),
            'revenue' => Booking::sum('price')
        ];
        return view('dashboard',compact('data'));
    }
}
