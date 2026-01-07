<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Course;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cartItems = Cart::with('course.mentor.user')
            ->where('user_id', auth()->id())
            ->get();
        
        $total = $cartItems->sum(function($item) {
            return $item->course->discount_price ?? $item->course->price;
        });
        
        return view('cart.index', compact('cartItems', 'total'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
        ]);

        $exists = Cart::where('user_id', auth()->id())
            ->where('course_id', $validated['course_id'])
            ->exists();

        if ($exists) {
            return redirect()->back()->with('info', 'Course already in cart');
        }

        Cart::create([
            'user_id' => auth()->id(),
            'course_id' => $validated['course_id'],
        ]);

        return redirect()->route('cart.index')->with('success', 'Course added to cart');
    }

    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) {
            return redirect()->back()->with('error', 'Unauthorized action');
        }

        $cart->delete();
        
        return redirect()->route('cart.index')->with('success', 'Course removed from cart');
    }

    public function clear()
    {
        Cart::where('user_id', auth()->id())->delete();
        
        return redirect()->route('cart.index')->with('success', 'Cart cleared successfully');
    }
}