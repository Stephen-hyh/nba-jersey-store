<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);
            if (strlen($search) <= 100) {
                $query->where(function($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                      ->orWhereHas('user', function($userQuery) use ($search) {
                          $userQuery->where('name', 'like', "%{$search}%")
                                   ->orWhere('email', 'like', "%{$search}%");
                      });
                });
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payment status
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $orders = $query->latest()->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.jersey.images', 'items.jersey.team']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update(['status' => $validated['status']]);

        return redirect()->back()->with('success', 'Order status updated successfully!');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,failed,refunded',
        ]);

        $order->update(['payment_status' => $validated['payment_status']]);

        return redirect()->back()->with('success', 'Payment status updated successfully!');
    }

    public function destroy(Order $order)
    {
        $order->delete();
        return redirect()->route('admin.orders.index')
            ->with('success', 'Order deleted successfully!');
    }

    /**
     * Batch update order status
     */
    public function batchUpdateStatus(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:mark_paid,mark_processing,mark_shipped,mark_delivered',
            'order_ids' => 'required|array',
            'order_ids.*' => 'exists:orders,id'
        ]);

        $orders = Order::whereIn('id', $validated['order_ids']);
        
        switch ($validated['action']) {
            case 'mark_paid':
                $orders->update(['payment_status' => 'paid']);
                $message = 'Selected orders marked as paid.';
                break;
            case 'mark_processing':
                $orders->update(['status' => 'processing', 'payment_status' => 'paid']);
                $message = 'Selected orders marked as processing and paid.';
                break;
            case 'mark_shipped':
                $orders->update(['status' => 'shipped']);
                $message = 'Selected orders marked as shipped.';
                break;
            case 'mark_delivered':
                $orders->update(['status' => 'delivered']);
                $message = 'Selected orders marked as delivered.';
                break;
        }

        return redirect()->back()->with('success', $message);
    }
}
