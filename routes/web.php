<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceItemController;
use App\Models\Sale;
use App\Models\ServiceItem;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('public/sales/{sale}/invoice', [SaleController::class, 'publicInvoice'])
    ->name('sales.public-invoice')
    ->middleware('signed');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'totalSales' => Sale::where('status', 'paid')->sum('total'),
            'totalTransactions' => Sale::count(),
            'totalServiceItems' => ServiceItem::count(),
            'myRole' => auth()->user()?->getRoleNames()?->implode(', ') ?? '-',
        ]);
    })->name('dashboard');

    Route::resource('sales', SaleController::class)
        ->except(['edit', 'update'])
        ->middleware('role:super_user|super_admin|user');
    Route::get('sales/{sale}/invoice', [SaleController::class, 'invoice'])
        ->name('sales.invoice')
        ->middleware('role:super_user|super_admin|user');
    Route::patch('sales/{sale}/mark-paid', [SaleController::class, 'markPaid'])
        ->name('sales.mark-paid')
        ->middleware('role:super_user|super_admin|user');
    Route::patch('sales/{sale}/cancel', [SaleController::class, 'cancel'])
        ->name('sales.cancel')
        ->middleware('role:super_user|super_admin|user');
    Route::post('sales/{sale}/send-email', [SaleController::class, 'sendInvoiceEmail'])
        ->name('sales.send-email')
        ->middleware('role:super_user|super_admin|user');
    Route::post('sales/{sale}/send-whatsapp', [SaleController::class, 'sendInvoiceWhatsapp'])
        ->name('sales.send-whatsapp')
        ->middleware('role:super_user|super_admin|user');

    Route::middleware('role:super_user|super_admin')->group(function () {
        Route::resource('customers', CustomerController::class)->except(['show']);
        Route::resource('service-items', ServiceItemController::class)->except(['show']);
        Route::get('reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
