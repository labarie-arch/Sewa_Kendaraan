<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rental;
use Illuminate\Http\Request;

class RentalController extends Controller
{
    public function index()
    {
        $rentals = Rental::with(['user', 'vehicle'])->latest()->get();
        return view('admin.rentals.index', compact('rentals'));
    }

    public function updateStatus(Request $request, Rental $rental)
    {
        $validated = $request->validate([
            'status' => 'required|in:booked,ongoing,returned,cancelled',
        ]);

        $rental->update($validated);

        // If status is returned, increase vehicle stock
        if ($validated['status'] === 'returned' && $rental->status !== 'returned') {
            $rental->vehicle->increment('stock');
        }

        return redirect()->route('admin.rentals.index')
            ->with('success', 'Status penyewaan berhasil diupdate');
    }
}
