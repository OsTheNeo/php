<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class OrderController extends Controller
{
    /**
     * GET /orders?startDate=2024-01-01&endDate=2024-12-31
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'startDate' => 'required|date',
            'endDate'   => 'required|date|after_or_equal:startDate',
        ]);

        $startDate = Carbon::parse($validated['startDate'])->startOfDay();
        $endDate = Carbon::parse($validated['endDate'])->endOfDay();

        $orders = DB::select(
            DB::raw(
                """SELECT
                    o.order_id,
                    o.order_date::date AS order_date,
                    CONCAT(c.first_name, ' ', c.last_name) AS customer_name,
                    p.name AS product_name,
                    SUM(oi.quantity) AS total_quantity,
                    SUM(oi.quantity * oi.price) AS total_price
                FROM orders o
                JOIN customers c ON o.customer_id = c.customer_id
                JOIN order_items oi ON o.order_id = oi.order_id
                JOIN products p ON oi.product_id = p.product_id
                WHERE o.order_date BETWEEN :start AND :end
                GROUP BY o.order_id, order_date, customer_name, product_name
                ORDER BY o.order_date DESC"""
            ),
            ['start' => $startDate, 'end' => $endDate]
        );

        return response()->json($orders);
    }
}
