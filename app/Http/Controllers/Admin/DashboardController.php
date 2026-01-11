<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vehicle;
use App\Models\Rental;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_vehicles' => Vehicle::count(),
            'total_rentals' => Rental::count(),
            'ongoing_rentals' => Rental::where('status', 'ongoing')->count(),
            'total_revenue' => Rental::where('status', 'returned')->sum('total_price'),
        ];

        $recent_rentals = Rental::with(['user', 'vehicle'])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_rentals'));
    }
}
