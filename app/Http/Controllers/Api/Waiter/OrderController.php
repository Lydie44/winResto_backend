<?php

namespace App\Http\Controllers\Api\Waiter;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Dish;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $orders = Order::with(['table', 'items.dish', 'user'])
            ->when($request->status, function ($query, $status) {
                return $query->where('status', $status);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($orders);
    }

    public function show(int $id)
    {
        $order = Order::with(['table', 'items.dish', 'user'])->findOrFail($id);
        return response()->json($order);
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_id' => 'required|exists:restaurant_tables,id',
            'items' => 'required|array|min:1',
            'items.*.dish_id' => 'required|exists:dishes,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.notes' => 'nullable|string',
        ]);

        $order = Order::create([
            'table_id' => $request->table_id,
            'user_id' => $request->user()->id,
            'status' => 'pending',
            'total' => 0,
        ]);

        $total = 0;
        foreach ($request->items as $item) {
            $dish = Dish::find($item['dish_id']);
            $subtotal = $dish->price * $item['quantity'];
            $total += $subtotal;

            OrderItem::create([
                'order_id' => $order->id,
                'dish_id' => $item['dish_id'],
                'quantity' => $item['quantity'],
                'price' => $dish->price,
                'subtotal' => $subtotal,
                'notes' => $item['notes'] ?? null,
            ]);
        }

        $order->update(['total' => $total]);

        return response()->json($order->load(['table', 'items.dish']), 201);
    }

    public function update(Request $request, int $id)
    {
        $order = Order::findOrFail($id);
        $order->update($request->only(['status', 'notes']));
        return response()->json($order);
    }

    public function updateStatus(Request $request, int $id)
    {
        $request->validate([
            'status' => 'required|in:pending,preparing,ready,served,completed,cancelled',
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return response()->json($order);
    }

    public function addItem(Request $request, int $id)
    {
        $request->validate([
            'dish_id' => 'required|exists:dishes,id',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);

        $order = Order::findOrFail($id);
        $dish = Dish::find($request->dish_id);
        $subtotal = $dish->price * $request->quantity;

        $item = OrderItem::create([
            'order_id' => $order->id,
            'dish_id' => $request->dish_id,
            'quantity' => $request->quantity,
            'price' => $dish->price,
            'subtotal' => $subtotal,
            'notes' => $request->notes,
        ]);

        $order->update(['total' => $order->total + $subtotal]);

        return response()->json($item, 201);
    }

    public function removeItem(int $orderId, int $itemId)
    {
        $item = OrderItem::findOrFail($itemId);
        $order = Order::findOrFail($orderId);

        $order->update(['total' => $order->total - $item->subtotal]);
        $item->delete();

        return response()->json(['message' => 'Article supprimé avec succès.']);
    }

    public function stats(Request $request)
    {
        $userId = $request->user()->id;

        $stats = [
            'total_orders' => Order::where('user_id', $userId)->count(),
            'pending_orders' => Order::where('user_id', $userId)->where('status', 'pending')->count(),
            'today_orders' => Order::where('user_id', $userId)
                ->whereDate('created_at', today())
                ->count(),
            'total_revenue' => Order::where('user_id', $userId)
                ->whereIn('status', ['completed', 'served'])
                ->sum('total'),
        ];

        return response()->json($stats);
    }
}