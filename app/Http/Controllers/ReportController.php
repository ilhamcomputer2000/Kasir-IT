<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function sales(Request $request): View
    {
        abort_unless(Gate::allows('viewAny', Sale::class), 403);

        $from = $request->input('from', now()->startOfMonth()->toDateString());
        $to = $request->input('to', now()->toDateString());
        $allowedPerPage = [10, 25, 50, 100];
        $perPage = (int) $request->query('per_page', 20);
        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 20;
        }

        $query = Sale::with(['customer', 'cashier'])
            ->whereBetween('sale_date', [$from, $to]);

        $sales = (clone $query)->latest('sale_date')->paginate($perPage)->withQueryString();
        $summary = [
            'total_transactions' => (clone $query)->count(),
            'gross_sales' => (clone $query)->sum('subtotal'),
            'total_discount' => (clone $query)->sum('discount'),
            'net_sales' => (clone $query)->sum('total'),
        ];

        return view('reports.sales', compact('sales', 'summary', 'from', 'to', 'perPage'));
    }
}
