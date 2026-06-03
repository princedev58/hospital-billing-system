<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Response;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function daily(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));

        $bills = Bill::with('patient')
            ->whereDate('date', $date)
            ->latest()
            ->get();

        $totalRevenue = Payment::whereDate('payment_date', $date)->sum('amount');
        $totalBills = $bills->count();
        $totalAmount = $bills->sum('total_amount');
        $paidAmount = $bills->filter(fn($b) => $b->payment_status === 'paid')->sum('total_amount');
        $unpaidAmount = $bills->filter(fn($b) => $b->payment_status === 'unpaid' || $b->payment_status === 'partial')->sum('total_amount');

        $payments = Payment::with('bill.patient')
            ->whereDate('payment_date', $date)
            ->latest()
            ->get();

        return view('reports.daily', compact(
            'date', 'bills', 'totalRevenue', 'totalBills',
            'totalAmount', 'paidAmount', 'unpaidAmount', 'payments'
        ));
    }

    public function weekly(Request $request)
    {
        $weekStart = $request->input('week_start', now()->startOfWeek()->format('Y-m-d'));
        $weekEnd = now()->parse($weekStart)->endOfWeek()->format('Y-m-d');

        $bills = Bill::with('patient')
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->latest()
            ->get();

        $totalRevenue = Payment::whereBetween('payment_date', [$weekStart, $weekEnd])->sum('amount');
        $totalBills = $bills->count();
        $totalAmount = $bills->sum('total_amount');

        $payments = Payment::with('bill.patient')
            ->whereBetween('payment_date', [$weekStart, $weekEnd])
            ->latest()
            ->get();

        $dailyBreakdown = Bill::select(
            DB::raw("date as day"),
            DB::raw('COUNT(*) as bill_count'),
            DB::raw('SUM(total_amount) as total')
        )
        ->whereBetween('date', [$weekStart, $weekEnd])
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        return view('reports.weekly', compact(
            'weekStart', 'weekEnd', 'bills', 'totalRevenue',
            'totalBills', 'totalAmount', 'payments', 'dailyBreakdown'
        ));
    }

    public function monthly(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));

        $bills = Bill::with('patient')
            ->whereYear('date', now()->parse($month)->year)
            ->whereMonth('date', now()->parse($month)->month)
            ->latest()
            ->get();

        $totalRevenue = Payment::whereYear('payment_date', now()->parse($month)->year)
            ->whereMonth('payment_date', now()->parse($month)->month)
            ->sum('amount');

        $totalBills = $bills->count();
        $totalAmount = $bills->sum('total_amount');

        $payments = Payment::with('bill.patient')
            ->whereYear('payment_date', now()->parse($month)->year)
            ->whereMonth('payment_date', now()->parse($month)->month)
            ->latest()
            ->get();

        $weeklyBreakdown = Bill::select(
            DB::raw("strftime('%W', date) as week_number"),
            DB::raw('COUNT(*) as bill_count'),
            DB::raw('SUM(total_amount) as total')
        )
        ->whereYear('date', now()->parse($month)->year)
        ->whereMonth('date', now()->parse($month)->month)
        ->groupBy('week_number')
        ->orderBy('week_number')
        ->get();

        return view('reports.monthly', compact(
            'month', 'bills', 'totalRevenue',
            'totalBills', 'totalAmount', 'payments', 'weeklyBreakdown'
        ));
    }

    public function revenue(Request $request)
    {
        $year = $request->input('year', now()->format('Y'));

        $monthlyRevenue = Payment::select(
            DB::raw("strftime('%m', payment_date) as month"),
            DB::raw("strftime('%Y', payment_date) as year"),
            DB::raw('SUM(amount) as total'),
            DB::raw('COUNT(*) as payment_count')
        )
        ->whereYear('payment_date', $year)
        ->groupBy('year', 'month')
        ->orderBy('month')
        ->get();

        $totalYearlyRevenue = $monthlyRevenue->sum('total');
        $totalPayments = $monthlyRevenue->sum('payment_count');

        $serviceRevenue = DB::table('bill_details')
            ->join('services', 'bill_details.service_id', '=', 'services.id')
            ->join('bills', 'bill_details.bill_id', '=', 'bills.id')
            ->whereYear('bills.date', $year)
            ->select(
                'services.name',
                DB::raw('SUM(bill_details.total) as total'),
                DB::raw('SUM(bill_details.quantity) as quantity')
            )
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total')
            ->get();

        $years = Bill::select(DB::raw("strftime('%Y', date) as year"))
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        return view('reports.revenue', compact(
            'monthlyRevenue', 'totalYearlyRevenue', 'totalPayments',
            'serviceRevenue', 'year', 'years'
        ));
    }

    public function patientHistory(Request $request)
    {
        $search = $request->input('search');

        $query = Bill::with('patient', 'billDetails.service', 'payments')
            ->when($search, function ($q) use ($search) {
                $q->whereHas('patient', function ($sq) use ($search) {
                    $sq->where('name', 'like', "%{$search}%");
                });
            })
            ->latest('date');

        $bills = $query->paginate(15);

        return view('reports.patient_history', compact('bills', 'search'));
    }

    /**
     * Export daily report as PDF.
     */
    public function dailyPdf(Request $request)
    {
        $date = $request->input('date', now()->format('Y-m-d'));

        $bills = Bill::with('patient')
            ->whereDate('date', $date)
            ->latest()
            ->get();

        $totalRevenue = Payment::whereDate('payment_date', $date)->sum('amount');
        $totalBills = $bills->count();
        $totalAmount = $bills->sum('total_amount');

        $payments = Payment::with('bill.patient')
            ->whereDate('payment_date', $date)
            ->latest()
            ->get();

        $pdf = Pdf::loadView('reports.pdf_daily', compact(
            'date', 'bills', 'totalRevenue', 'totalBills', 'totalAmount', 'payments'
        ));

        return $pdf->download('daily-report-' . $date . '.pdf');
    }

    /**
     * Export weekly report as PDF.
     */
    public function weeklyPdf(Request $request)
    {
        $weekStart = $request->input('week_start', now()->startOfWeek()->format('Y-m-d'));
        $weekEnd = now()->parse($weekStart)->endOfWeek()->format('Y-m-d');

        $bills = Bill::with('patient')
            ->whereBetween('date', [$weekStart, $weekEnd])
            ->latest()
            ->get();

        $totalRevenue = Payment::whereBetween('payment_date', [$weekStart, $weekEnd])->sum('amount');
        $totalBills = $bills->count();
        $totalAmount = $bills->sum('total_amount');

        $dailyBreakdown = Bill::select(
            DB::raw("date as day"),
            DB::raw('COUNT(*) as bill_count'),
            DB::raw('SUM(total_amount) as total')
        )
        ->whereBetween('date', [$weekStart, $weekEnd])
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $pdf = Pdf::loadView('reports.pdf_weekly', compact(
            'weekStart', 'weekEnd', 'bills', 'totalRevenue',
            'totalBills', 'totalAmount', 'dailyBreakdown'
        ));

        return $pdf->download('weekly-report-' . $weekStart . '.pdf');
    }

    /**
     * Export monthly report as PDF.
     */
    public function monthlyPdf(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));

        $bills = Bill::with('patient')
            ->whereYear('date', now()->parse($month)->year)
            ->whereMonth('date', now()->parse($month)->month)
            ->latest()
            ->get();

        $totalRevenue = Payment::whereYear('payment_date', now()->parse($month)->year)
            ->whereMonth('payment_date', now()->parse($month)->month)
            ->sum('amount');

        $totalBills = $bills->count();
        $totalAmount = $bills->sum('total_amount');

        $weeklyBreakdown = Bill::select(
            DB::raw("strftime('%W', date) as week_number"),
            DB::raw('COUNT(*) as bill_count'),
            DB::raw('SUM(total_amount) as total')
        )
        ->whereYear('date', now()->parse($month)->year)
        ->whereMonth('date', now()->parse($month)->month)
        ->groupBy('week_number')
        ->orderBy('week_number')
        ->get();

        $pdf = Pdf::loadView('reports.pdf_monthly', compact(
            'month', 'bills', 'totalRevenue',
            'totalBills', 'totalAmount', 'weeklyBreakdown'
        ));

        return $pdf->download('monthly-report-' . $month . '.pdf');
    }

    /**
     * Export revenue report as PDF.
     */
    public function revenuePdf(Request $request)
    {
        $year = $request->input('year', now()->format('Y'));

        $monthlyRevenue = Payment::select(
            DB::raw("strftime('%m', payment_date) as month"),
            DB::raw("strftime('%Y', payment_date) as year"),
            DB::raw('SUM(amount) as total'),
            DB::raw('COUNT(*) as payment_count')
        )
        ->whereYear('payment_date', $year)
        ->groupBy('year', 'month')
        ->orderBy('month')
        ->get();

        $totalYearlyRevenue = $monthlyRevenue->sum('total');
        $totalPayments = $monthlyRevenue->sum('payment_count');

        $serviceRevenue = DB::table('bill_details')
            ->join('services', 'bill_details.service_id', '=', 'services.id')
            ->join('bills', 'bill_details.bill_id', '=', 'bills.id')
            ->whereYear('bills.date', $year)
            ->select(
                'services.name',
                DB::raw('SUM(bill_details.total) as total'),
                DB::raw('SUM(bill_details.quantity) as quantity')
            )
            ->groupBy('services.id', 'services.name')
            ->orderByDesc('total')
            ->get();

        $pdf = Pdf::loadView('reports.pdf_revenue', compact(
            'monthlyRevenue', 'totalYearlyRevenue', 'totalPayments',
            'serviceRevenue', 'year'
        ));

        return $pdf->download('revenue-report-' . $year . '.pdf');
    }
}
