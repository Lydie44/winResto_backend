<?php

namespace App\Http\Controllers\Api\Waiter;

use App\Http\Controllers\Controller;
use App\Models\Dish;
use Illuminate\Http\Request;

class DishController extends Controller
{
    public function index(Request $request)
    {
        try {
            $dishes = Dish::with('category')
                ->when($request->category_id, function ($query, $categoryId) {
                    return $query->where('category_id', $categoryId);
                })
                ->when($request->search, function ($query, $search) {
                    return $query->where('name', 'like', "%{$search}%");
                })
                ->where('is_active', true)
                ->get();

            return response()->json($dishes);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function show(int $id)
    {
        try {
            $dish = Dish::with('category')->findOrFail($id);
            return response()->json($dish);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }
}