<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Medicine;

class DashboardController extends Controller
{
    /**
     * Show the pharmacy dashboard summary.
     */
    public function index()
    {
        $medicines = Medicine::withSum('batches', 'quantity')->get();

        $stats = [
            'medicines' => $medicines->count(),
            'total_stock' => (int) $medicines->sum('batches_sum_quantity'),
            'low_stock' => $medicines->filter->isLowStock()->count(),
            'expiring_soon' => Batch::expiringSoon()->count(),
            'expired' => Batch::expired()->count(),
        ];

        $lowStock = $medicines->filter->isLowStock()->take(5);

        $expiringBatches = Batch::with('medicine')
            ->expiringSoon()
            ->orderBy('expiry_date')
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'lowStock', 'expiringBatches'));
    }
}
