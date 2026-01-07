<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Cart;
use App\Models\Enrollment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['items.course', 'user'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);
        
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['items.course.mentor.user', 'user']);
        
        return view('orders.show', compact('order'));
    }

    public function create()
    {
        $cartItems = Cart::with('course')->where('user_id', auth()->id())->get();
        
        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }
        
        $total = $cartItems->sum(function($item) {
            return $item->course->discount_price ?? $item->course->price;
        });
        
        return view('orders.create', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|max:50',
        ]);

        $cartItems = Cart::with('course')->where('user_id', auth()->id())->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty');
        }

        $total = $cartItems->sum(function($item) {
            return $item->course->discount_price ?? $item->course->price;
        });

        DB::beginTransaction();
        
        try {
            $order = Order::create([
                'user_id' => auth()->id(),
                'total' => $total,
                'status' => 'pending',
                'payment_method' => $validated['payment_method'],
            ]);

            foreach ($cartItems as $cartItem) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'course_id' => $cartItem->course_id,
                    'price' => $cartItem->course->discount_price ?? $cartItem->course->price,
                ]);

                Enrollment::create([
                    'user_id' => auth()->id(),
                    'course_id' => $cartItem->course_id,
                    'enrolled_at' => now(),
                ]);

                $cartItem->course->increment('students_count');
            }

            Cart::where('user_id', auth()->id())->delete();

            $order->update(['status' => 'completed']);

            DB::commit();

            return redirect()->route('orders.show', $order)->with('success', 'Order placed successfully');
            
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Order failed. Please try again.');
        }
    }

    public function destroy(Order $order)
    {
        if ($order->status === 'completed') {
            return redirect()->back()->with('error', 'Cannot delete completed order');
        }

        $order->delete();
        
        return redirect()->route('orders.index')->with('success', 'Order cancelled successfully');
    }
}