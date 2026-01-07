<?php

namespace App\Http\Controllers\Mentor;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $mentor = auth()->user()->mentor;

        // Filter by date range
        $startDate = $request->input('start_date', now()->subMonths(6));
        $endDate = $request->input('end_date', now());

        // Total Revenue
        $totalRevenue = OrderItem::whereHas('course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('price');

        // Revenue by course
        $revenueByCourse = OrderItem::whereHas('course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->whereBetween('order_items.created_at', [$startDate, $endDate])
            ->select('course_id', DB::raw('SUM(price) as total_revenue'), DB::raw('COUNT(*) as total_sales'))
            ->with('course')
            ->groupBy('course_id')
            ->orderByDesc('total_revenue')
            ->get();

        // Monthly revenue
        $monthlyRevenue = OrderItem::whereHas('course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->whereBetween('order_items.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE_FORMAT(order_items.created_at, "%Y-%m") as month'),
                DB::raw('SUM(price) as revenue'),
                DB::raw('COUNT(*) as sales')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        // Recent orders
        $recentOrders = Order::where('status', 'completed')
            ->whereHas('items.course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->with(['items' => function($q) use ($mentor) {
                $q->whereHas('course', function($q2) use ($mentor) {
                    $q2->where('mentor_id', $mentor->id);
                })->with('course');
            }, 'user'])
            ->latest()
            ->take(10)
            ->get();

        // Statistics
        $totalSales = OrderItem::whereHas('course', function($q) use ($mentor) {
                $q->where('mentor_id', $mentor->id);
            })
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $averageOrderValue = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

        return view('mentor.revenue.index', compact(
            'totalRevenue',
            'revenueByCourse',
            'monthlyRevenue',
            'recentOrders',
            'totalSales',
            'averageOrderValue',
            'startDate',
            'endDate'
        ));
    }

    public function courseRevenue(Request $request, $courseId)
    {
        $mentor = auth()->user()->mentor;

        $course = $mentor->courses()->findOrFail($courseId);

        $startDate = $request->input('start_date', now()->subMonths(6));
        $endDate = $request->input('end_date', now());

        $totalRevenue = OrderItem::where('course_id', $course->id)
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->sum('price');

        $totalSales = OrderItem::where('course_id', $course->id)
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->whereBetween('created_at', [$startDate, $endDate])
            ->count();

        $monthlySales = OrderItem::where('course_id', $course->id)
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })
            ->whereBetween('order_items.created_at', [$startDate, $endDate])
            ->select(
                DB::raw('DATE_FORMAT(order_items.created_at, "%Y-%m") as month'),
                DB::raw('SUM(price) as revenue'),
                DB::raw('COUNT(*) as sales')
            )
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('mentor.revenue.course', compact(
            'course',
            'totalRevenue',
            'totalSales',
            'monthlySales',
            'startDate',
            'endDate'
        ));
    }
}