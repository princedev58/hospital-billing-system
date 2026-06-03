<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\BillController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public welcome page - everyone can see this
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // User Management
    Route::resource('users', UserController::class);

    // Patient Management
    Route::resource('patients', PatientController::class);

    // Service Management
    Route::resource('services', ServiceController::class);

    // Billing Module
    Route::resource('bills', BillController::class);
    Route::get('/bills/{bill}/print', [BillController::class, 'print'])->name('bills.print');
    Route::get('/bills/{bill}/pdf', [BillController::class, 'downloadPdf'])->name('bills.pdf');

    // Payment Tracking
    Route::resource('payments', PaymentController::class);

    // Reports Module
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/daily', [ReportController::class, 'daily'])->name('daily');
        Route::get('/weekly', [ReportController::class, 'weekly'])->name('weekly');
        Route::get('/monthly', [ReportController::class, 'monthly'])->name('monthly');
        Route::get('/revenue', [ReportController::class, 'revenue'])->name('revenue');
        Route::get('/patient-history', [ReportController::class, 'patientHistory'])->name('patient-history');

        // PDF Downloads
        Route::get('/daily/pdf', [ReportController::class, 'dailyPdf'])->name('daily.pdf');
        Route::get('/weekly/pdf', [ReportController::class, 'weeklyPdf'])->name('weekly.pdf');
        Route::get('/monthly/pdf', [ReportController::class, 'monthlyPdf'])->name('monthly.pdf');
        Route::get('/revenue/pdf', [ReportController::class, 'revenuePdf'])->name('revenue.pdf');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Public API endpoint for welcome page stats
Route::get('/api/stats', function () {
    return response()->json([
        'patients' => \App\Models\Patient::count(),
        'services' => \App\Models\Service::count(),
        'bills' => \App\Models\Bill::count(),
        'revenue' => \App\Models\Payment::sum('amount'),
    ]);
});

require __DIR__.'/auth.php';
