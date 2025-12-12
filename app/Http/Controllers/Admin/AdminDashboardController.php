<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\Supplier;
use App\Models\StockMovement;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $startOfMonth = Carbon::now()->startOfMonth();
        $endOfMonth   = Carbon::now()->endOfMonth();

        // Total barang
        $totalItems = Item::count();

        // Barang masuk bulan ini
        $barangMasuk = StockMovement::where('type', 'in')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('quantity');

        // Barang keluar bulan ini
        $barangKeluar = StockMovement::where('type', 'out')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('quantity');

        // Grafik
        $chartIn = StockMovement::selectRaw("DATE(created_at) as date, SUM(quantity) as total")
            ->where('type', 'in')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $chartOut = StockMovement::selectRaw("DATE(created_at) as date, SUM(quantity) as total")
            ->where('type', 'out')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Siapkan data grafik (per hari)
        $days = [];
        $ins = [];
        $outs = [];

        for ($d = 1; $d <= Carbon::now()->daysInMonth; $d++) {
            $dateStr = Carbon::now()->startOfMonth()->copy()->addDays($d - 1)->toDateString();
            $days[] = $dateStr;
            $ins[$dateStr] = 0;
            $outs[$dateStr] = 0;
        }

        foreach ($chartIn as $row) {
            $ins[$row->date] = (int) $row->total;
        }

        foreach ($chartOut as $row) {
            $outs[$row->date] = (int) $row->total;
        }

        // KIRIM KE VIEW
        return view('admin.dashboard', [
            'totalBarang'     => $totalItems,
            'totalSupplier'   => Supplier::count(),
            'barangMasuk'     => $barangMasuk,
            'barangKeluar'    => $barangKeluar,
            'bulan'           => array_values($days),
            'grafikMasuk'     => array_values($ins),
            'grafikKeluar'    => array_values($outs),
            'stokRendah'      => Item::where('stock', '<=', 5)->orderBy('stock', 'asc')->get(),
        ]);
    }
}
