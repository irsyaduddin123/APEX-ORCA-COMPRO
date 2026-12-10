<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Validasi periode laporan
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        $startDate = $validated['start_date'] ?? null;
        $endDate = $validated['end_date'] ?? null;

        // Query dasar untuk laporan
        $reportQuery = Order::query();

        if ($startDate) {
            $reportQuery->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $reportQuery->whereDate('created_at', '<=', $endDate);
        }

        // Total omzet berdasarkan periode
        $totalRevenue = (clone $reportQuery)
            ->where('status', 'confirmed')
            ->sum('total_amount');

        // Jumlah pesanan berdasarkan status
        $totalConfirmed = (clone $reportQuery)
            ->where('status', 'confirmed')
            ->count();

        $totalPending = (clone $reportQuery)
            ->where('status', 'pending')
            ->count();

        $totalCancelled = (clone $reportQuery)
            ->where('status', 'cancelled')
            ->count();

        // Jumlah pesanan berdasarkan sumber
        $ordersBySource = (clone $reportQuery)
            ->where('status', 'confirmed')
            ->select('order_source', DB::raw('COUNT(*) as total'))
            ->groupBy('order_source')
            ->get();

        // Menentukan rentang grafik
        $chartStart = $startDate
            ? \Carbon\Carbon::parse($startDate)->startOfMonth()
            : ($endDate
                ? \Carbon\Carbon::parse($endDate)->startOfMonth()->subMonths(11)
                : now()->startOfMonth()->subMonths(11));

        $chartEnd = $endDate
            ? \Carbon\Carbon::parse($endDate)->endOfMonth()
            : now()->endOfMonth();

        // Query omzet bulanan
        $monthlyQuery = Order::where('status', 'confirmed');

        if ($startDate) {
            $monthlyQuery->whereDate('created_at', '>=', $startDate);
        } else {
            $monthlyQuery->where('created_at', '>=', $chartStart);
        }

        if ($endDate) {
            $monthlyQuery->whereDate('created_at', '<=', $endDate);
        } else {
            $monthlyQuery->where('created_at', '<=', now());
        }

        $monthlySales = $monthlyQuery
            ->select(
                DB::raw('MONTH(created_at) as month'),
                DB::raw('YEAR(created_at) as year'),
                DB::raw('SUM(total_amount) as revenue')
            )
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get();

        // Menyiapkan label dan data grafik
        $salesLabels = [];
        $salesData = [];

        for (
            $date = $chartStart->copy();
            $date->lte($chartEnd);
            $date->addMonth()
        ) {
            $salesLabels[] = $date->translatedFormat('M Y');

            $sale = $monthlySales->first(function ($item) use ($date) {
                return $item->year == $date->year
                    && $item->month == $date->month;
            });

            $salesData[] = $sale ? (float) $sale->revenue : 0;
        }

        return view('admin.reports.index', compact(
            'totalRevenue',
            'totalConfirmed',
            'totalPending',
            'totalCancelled',
            'salesLabels',
            'salesData',
            'ordersBySource'
        ));
    }
}