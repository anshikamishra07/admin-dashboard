<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function orderList(Request $request)
    {
        // Validate inputs
    $request->validate([
        'order_id' => 'nullable|numeric|min:1',
        'user_email' => 'nullable|string|max:255',
        'payment_status' => 'nullable|in:Paid,Failed,Pending',
        'order_type' => 'nullable|in:Learning Workshops,Ongoing Classes,Custom Enrollments,Assessment Tests,Coding Challenges',
        'from_date' => 'nullable|date',
        'to_date' => 'nullable|date|after_or_equal:from_date',
    ]);
    
        // Start building the query
        $query = DB::table('orders');

        // Apply filters if provided
        if ($request->filled('order_id')) {
            $query->where('id', $request->order_id);
        }

        if ($request->filled('user_email')) {
            $query->where('user_email', 'like', '%' . $request->user_email . '%');
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        if ($request->filled('order_type')) {
            $query->where('order_type', $request->order_type);
        }

        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Get paginated results (10 per page)
        $orders = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('admin.orders.list', compact('orders'));
    }

    public function exportOrders(Request $request)
{
    // Start building the same query as orderList
    $query = DB::table('orders');

    // Apply the same filters
    if ($request->filled('order_id')) {
        $query->where('id', $request->order_id);
    }

    if ($request->filled('user_email')) {
        $query->where('user_email', 'like', '%' . $request->user_email . '%');
    }

    if ($request->filled('payment_status')) {
        $query->where('payment_status', $request->payment_status);
    }

    if ($request->filled('order_type')) {
        $query->where('order_type', $request->order_type);
    }

    if ($request->filled('from_date')) {
        $query->whereDate('created_at', '>=', $request->from_date);
    }

    if ($request->filled('to_date')) {
        $query->whereDate('created_at', '<=', $request->to_date);
    }

    // Get all results (no pagination for export)
    $orders = $query->orderBy('created_at', 'desc')->get();

    // Create CSV content
    $csvData = "Order ID,User Name,Email,Amount,Payment Status,Order Type,GST Included,Created Date\n";

    foreach ($orders as $order) {
        $gstText = $order->gst_included ? 'Yes' : 'No';
        $csvData .= sprintf(
            "%d,%s,%s,%.2f,%s,%s,%s,%s\n",
            $order->id,
            $order->user_name,
            $order->user_email,
            $order->amount,
            $order->payment_status,
            $order->order_type,
            $gstText,
            date('Y-m-d H:i:s', strtotime($order->created_at))
        );
    }

    // Return CSV download
    return response($csvData)
        ->header('Content-Type', 'text/csv')
        ->header('Content-Disposition', 'attachment; filename="orders-export-' . date('Y-m-d') . '.csv"');
}
}
