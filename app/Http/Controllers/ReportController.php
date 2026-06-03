<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Exception;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class ReportController extends Controller
{
    public function index()
    {
        try {
            return view('reports.index');
        } catch (Exception $e) {
            Log::error('Failed to load reports index: ' . $e->getMessage());
            return redirect()->route('dashboard')
                ->with('error', 'Unable to load the reports page. Please try again.');
        }
    }

    public function daily(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to load daily report: ' . $e->getMessage());
            return redirect()->route('reports.index')
                ->with('error', 'Unable to load the daily report. Please try again.');
        }
    }

    public function weekly(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to load weekly report: ' . $e->getMessage());
            return redirect()->route('reports.index')
                ->with('error', 'Unable to load the weekly report. Please try again.');
        }
    }

    public function monthly(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to load monthly report: ' . $e->getMessage());
            return redirect()->route('reports.index')
                ->with('error', 'Unable to load the monthly report. Please try again.');
        }
    }

    public function revenue(Request $request)
    {
        try {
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

            $years = Bill::select(DB::raw('YEAR(date) as year'))
                ->distinct()
                ->orderByDesc('year')
                ->pluck('year');

            return view('reports.revenue', compact(
                'monthlyRevenue', 'totalYearlyRevenue', 'totalPayments',
                'serviceRevenue', 'year', 'years'
            ));
        } catch (Exception $e) {
            Log::error('Failed to load revenue report: ' . $e->getMessage());
            return redirect()->route('reports.index')
                ->with('error', 'Unable to load the revenue report. Please try again.');
        }
    }

    public function patientHistory(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to load patient history report: ' . $e->getMessage());
            return redirect()->route('reports.index')
                ->with('error', 'Unable to load the patient history report. Please try again.');
        }
    }

    /**
     * Export daily report as PDF.
     */
    public function dailyPdf(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to generate daily PDF report: ' . $e->getMessage(), [
                'date' => $request->input('date', now()->format('Y-m-d')),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('reports.index')
                ->with('error', 'Failed to generate the daily PDF report. Please try again.');
        }
    }

    /**
     * Export weekly report as PDF.
     */
    public function weeklyPdf(Request $request)
    {
        try {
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
        } catch (Exception $e) {
            Log::error('Failed to generate weekly PDF report: ' . $e->getMessage(), [
                'week_start' => $request->input('week_start', now()->startOfWeek()->format('Y-m-d')),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('reports.index')
                ->with('error', 'Failed to generate the weekly PDF report. Please try again.');
        }
    }

    /**
     * Export monthly report as PDF.
     */
    public function monthlyPdf(Request $request)
    {
        try {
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
                DB::raw('WEEK(date) as week_number'),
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
        } catch (Exception $e) {
            Log::error('Failed to generate monthly PDF report: ' . $e->getMessage(), [
                'month' => $request->input('month', now()->format('Y-m')),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('reports.index')
                ->with('error', 'Failed to generate the monthly PDF report. Please try again.');
        }
    }

    /**
     * Export revenue report as PDF.
     */
    public function revenuePdf(Request $request)
    {
        try {
            $year = $request->input('year', now()->format('Y'));

            $monthlyRevenue = Payment::select(
                DB::raw('MONTH(payment_date) as month'),
                DB::raw('YEAR(payment_date) as year'),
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
        } catch (Exception $e) {
            Log::error('Failed to generate revenue PDF report: ' . $e->getMessage(), [
                'year' => $request->input('year', now()->format('Y')),
                'trace' => $e->getTraceAsString(),
            ]);
            return redirect()->route('reports.index')
                ->with('error', 'Failed to generate the revenue PDF report. Please try again.');
        }
    }
}
