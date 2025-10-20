<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function stockSummary(Request $request)
    {
        $weeks = collect(range(5, 0))->map(function ($i) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = Carbon::now()->subWeeks($i)->endOfWeek();

            return [
                'label' => $startOfWeek->format('d M') . ' - ' . $endOfWeek->format('d M'),
                'start' => $startOfWeek,
                'end' => $endOfWeek,
            ];
        });

        $data = $weeks->map(function ($week) {
            $in = DB::table('transactions')
                ->where('type', 'in')
                ->whereBetween('transaction_date', [$week['start'], $week['end']])
                ->sum('quantity');

            $out = DB::table('transactions')
                ->where('type', 'out')
                ->whereBetween('transaction_date', [$week['start'], $week['end']])
                ->sum('quantity');

            return [
                'week' => $week['label'],
                'in' => (int) $in,
                'out' => (int) $out,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

     public function summary()
    {
      
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $totalIn = DB::table('transactions')
            ->where('type', 'in')
            ->whereBetween('transaction_date', [$startOfWeek, $endOfWeek])
            ->sum('quantity');

        $totalOut = DB::table('transactions')
            ->where('type', 'out')
            ->whereBetween('transaction_date', [$startOfWeek, $endOfWeek])
            ->sum('quantity');

       
        $stokIn = DB::table('transactions')
            ->where('type', 'in')
            ->sum('quantity');

        $stokOut = DB::table('transactions')
            ->where('type', 'out')
            ->sum('quantity');

        $currentStock = $stokIn - $stokOut;

        return response()->json([
            'success' => true,
            'data' => [
                'total_in' => (int) $totalIn,
                'total_out' => (int) $totalOut,
                'current_stock' => (int) $currentStock,
            ]
        ]);
    }

    public function itemStockSummary()
{
  
    $items = DB::table('transactions')
        ->join('items', 'transactions.item_id', '=', 'items.id')
        ->select(
            'items.id',
            'items.name',
            DB::raw("SUM(CASE WHEN transactions.type = 'in' THEN transactions.quantity ELSE 0 END) as total_in"),
            DB::raw("SUM(CASE WHEN transactions.type = 'out' THEN transactions.quantity ELSE 0 END) as total_out")
        )
        ->groupBy('items.id', 'items.name')
        ->orderBy('items.name', 'asc')
        ->get()
        ->map(function ($item) {
            $item->current_stock = (int) $item->total_in - (int) $item->total_out;
            return $item;
        });

    return response()->json([
        'success' => true,
        'data' => $items
    ]);
}

}
