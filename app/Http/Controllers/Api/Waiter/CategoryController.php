<?php

namespace App\Http\Controllers\Api\Waiter;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::withCount('dishes')->get();
        return response()->json($categories);
    }

    public function getDishes($id)
    {
        $category = Category::with(['dishes' => function ($query) {
            $query->where('is_active', true);
        }])->findOrFail($id);

        return response()->json($category->dishes);
    }
}