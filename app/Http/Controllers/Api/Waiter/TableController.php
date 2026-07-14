<?php

namespace App\Http\Controllers\Api\Waiter;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        try {
            $tables = RestaurantTable::with('zone')->get();
            return response()->json($tables);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id)
    {
        try {
            $table = RestaurantTable::with('zone')->findOrFail($id);
            return response()->json($table);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateStatus(Request $request, int $id)
    {
        try {
            $request->validate([
                'status' => 'required|in:available,occupied,reserved,maintenance',
            ]);

            $table = RestaurantTable::findOrFail($id);
            $table->update(['status' => $request->status]);

            return response()->json($table);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}