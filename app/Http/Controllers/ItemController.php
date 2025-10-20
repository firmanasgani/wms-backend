<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Item;
use Illuminate\Support\Facades\Auth;
class ItemController extends Controller
{
    public function index(Request $req) {
        $query = Item::query();


        if($req->has('search')) {
            $search = $req->get('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%")
                ->orWhere('sku', 'like', "%{$search}%");
        }

        if($req->has('sort_by') && $req->has('sort_dir')) {
            $query->orderBy($req->get('sort_by'), $req->get('sort_dir'));
        }else {
            $query->orderBy('created_at', 'desc');
        }

        return response()->json([
            'status' => 'success',
            'data' => $query->get()
        ]);
    }

    public function show($id) {
        $item = Item::find($id);

        if(!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $item
        ]);
    }

    public function store(Request $req) {
        $user = Auth::user();
        if($user->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }
          $req->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100|unique:items,sku',
            'stock' => 'required|integer|min:0',
            'rack_location' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        $item = Item::create([
            'id' => (string) Str::uuid(),
            'name' => $req->name,
            'sku' => $req->sku,
            'stock' => $req->stock,
            'rack_location' => $req->rack_location,
            'description' => $req->description,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Item created successfully.',
            'data' => $item
        ], 201);
    }

    public function update(Request $req, $id) {
        $user = Auth::user();
        if($user->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }
        $req->validate([
            'name' => 'required|string|max:255',
            'sku' => 'required|string|max:100',
            'stock' => 'required|integer|min:0',
            'rack_location' => 'required|string|max:100',
            'description' => 'nullable|string'
        ]);

        $item = Item::find($id);
        if(!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found'
            ], 404);
        }
        $item->update([
            'name' => $req->name,
            'sku' => $req->sku,
            'stock' => $req->stock,
            'rack_location' => $req->rack_location,
            'description' => $req->description,
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Item updated successfully.',
            'data' => $item
        ]);
    }

    public function destroy($id) {
        $user = Auth::user();
        if($user->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized'
            ], 403);
        }
        $item = Item::find($id);
        if(!$item) {
            return response()->json([
                'status' => 'error',
                'message' => 'Item not found'
            ], 404);
        }
        $item->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Item deleted successfully.'
        ]);
    }
}
