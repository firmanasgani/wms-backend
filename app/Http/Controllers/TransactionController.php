<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaction::with('item');

        if ($request->has('type')) {
            $query->where('type', $request->get('type')); 
        }

        if($request->has('item_id')) {
            $query->where('item_id', $request->get('item_id'));
        }

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->whereHas('item', function ($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('sku', 'like', "%$search%");
            });
        }

        if($request->has('date_from')) {
            $query->whereDate('transaction_date', '>=', $request->get('date_from'));
        }
        if($request->has('date_to')) {
            $query->whereDate('transaction_date', '<=', $request->get('date_to'));
        }

        if($request->has('sort_by') && $request->has('sort_dir')) {
            $query->orderBy($request->get('sort_by'), $request->get('sort_dir'));
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $transactions = $query->get();

        return response()->json([
            'status' => 'success',
            'data' => $transactions
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'description' => 'nullable|string',
            'transaction_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $item = Item::findOrFail($request->item_id);
        if(!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found.'
            ], 404);
        }

        DB::beginTransaction();

        try {
            if ($request->type === 'out') {
                if ($item->stock < $request->quantity) {
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Not enough stock available.'
                    ], 400);
                }

                $item->stock -= $request->quantity;
            } else {
                $item->stock += $request->quantity;
            }

            $item->updated_by = Auth::id();
            $item->save();

            $transaction = Transaction::create([
                'id' => (string) Str::uuid(),
                'item_id' => $item->id,
                'type' => $request->type,
                'quantity' => $request->quantity,
                'user_id' => Auth::id(),
                'notes' => $request->notes,
                'transaction_date' => $request->transaction_date,
                'description' => $request->description,
                'created_by' => Auth::id(),
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Transaction recorded successfully.',
                'data' => $transaction->load('item')
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'status' => 'error',
                'message' => 'Failed to record transaction.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    // ✅ Detail transaksi
    public function show($id)
    {
        $transaction = Transaction::with('item')->find($id);

        if (!$transaction) {
            return response()->json(['status' => 'error', 'message' => 'Transaction not found'], 404);
        }

        return response()->json(['status' => 'success', 'data' => $transaction]);
    }
}
