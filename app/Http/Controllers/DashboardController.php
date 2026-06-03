<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Service;
use App\Models\Bill;
use App\Models\Payment;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    public function index()
    {
        // Initialize all variables to safe defaults before the try block
        $totalPatients = 0;
        $totalServices = 0;
        $totalBills = 0;
        $totalRevenue = 0;
        $outstandingBalance = 0;
        $recentBills = collect();
        $monthlyRevenue = collect();
        $billsByStatus = collect();

        try {
            $totalPatients = Patient::count();
            $totalServices = Service::count();
            $totalBills = Bill::count();
            $totalRevenue = Payment::sum('amount');
            $outstandingBalance = Bill::where('payment_status', '!=', 'paid')
                ->select(DB::raw('SUM(total_amount) - COALESCE((SELECT SUM(amount) FROM payments WHERE payments.bill_id = bills.id), 0) as outstanding'))
                ->value('outstanding') ?? 0;

            $recentBills = Bill::with('patient')
                ->latest()
                ->take(10)
                ->get();

            $monthlyRevenue = Payment::select(
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('YEAR(payment_date) as year'),
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(6)
            ->get();

            $billsByStatus = Bill::select('payment_status', DB::raw('count(*) as count'))
                ->groupBy('payment_status')
                ->get()
                ->keyBy('payment_status');
        } catch (Exception $e) {
            Log::error('Dashboard loading error: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
        }

        return view('dashboard', compact(
            'totalPatients',
            'totalServices',
            'totalBills',
            'totalRevenue',
            'outstandingBalance',
            'recentBills',
            'monthlyRevenue',
            'billsByStatus'
        ));
    }
}
