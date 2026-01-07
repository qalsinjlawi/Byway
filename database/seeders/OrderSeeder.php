<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Enrollment;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $enrollments = Enrollment::with('course')->get();

        $paymentMethods = ['credit_card', 'paypal', 'stripe', 'bank_transfer'];

        foreach ($enrollments as $enrollment) {
            // Check if order already exists
            $existingOrder = Order::whereHas('items', function($q) use ($enrollment) {
                $q->where('course_id', $enrollment->course_id);
            })->where('user_id', $enrollment->user_id)->first();

            if (!$existingOrder) {
                $course = $enrollment->course;
                $price = $course->discount_price ?? $course->price;

                $order = Order::create([
                    'user_id' => $enrollment->user_id,
                    'total' => $price,
                    'status' => 'completed',
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'created_at' => $enrollment->enrolled_at,
                    'updated_at' => $enrollment->enrolled_at,
                ]);

                OrderItem::create([
                    'order_id' => $order->id,
                    'course_id' => $course->id,
                    'price' => $price,
                    'created_at' => $enrollment->enrolled_at,
                    'updated_at' => $enrollment->enrolled_at,
                ]);
            }
        }
    }
}