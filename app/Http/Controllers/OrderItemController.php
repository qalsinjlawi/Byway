<?php

namespace App\Http\Controllers;

use App\Models\OrderItem;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderItemController extends Controller
{
    public function index(Order $order)
    {
        $items = $order->items()->with('course.mentor.user')->get();
        
        return view('order-items.index', compact('order', 'items'));
    }

    public function show(OrderItem $item)
    {
        $item->load(['order', 'course.mentor.user']);
        
        return view('order-items.show', compact('item'));
    }

    public function destroy(OrderItem $item)
    {
        if ($item->order->status === 'completed') {
            return redirect()->back()->with('error', 'Cannot delete items from completed order');
        }

        $orderId = $item->order_id;
        $item->delete();
        
        $order = Order::find($orderId);
        $newTotal = $order->items()->sum('price');
        $order->update(['total' => $newTotal]);
        
        return redirect()->route('orders.show', $orderId)->with('success', 'Item removed successfully');
    }
}