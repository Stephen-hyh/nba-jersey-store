@extends('layouts.admin')

@section('title', 'Order Details')
@section('header', 'Order #' . $order->order_number)

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">Order #{{ $order->order_number }}</h2>
            <p class="text-gray-600">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Orders</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Order Items -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold text-lg mb-4">Order Items</h3>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex gap-4 pb-4 border-b">
                            <div class="w-16 h-16 bg-gray-50 rounded overflow-hidden flex-shrink-0">
                                @if($item->jersey && $item->jersey->images->count() > 0)
                                    <img src="{{ asset($item->jersey->images->first()->image_path) }}" 
                                         alt="{{ $item->jersey_name }}"
                                         class="w-full h-full object-contain">
                                @endif
                            </div>
                            <div class="flex-1">
                                <h4 class="font-medium">{{ $item->jersey_name ?? $item->jersey->name ?? 'N/A' }}</h4>
                                <p class="text-sm text-gray-600">{{ $item->jersey->team->name ?? 'N/A' }}</p>
                                <p class="text-sm text-gray-500">Size: {{ $item->size }} | Quantity: {{ $item->quantity }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-bold">${{ number_format($item->subtotal, 2) }}</p>
                                <p class="text-sm text-gray-600">${{ number_format($item->unit_price, 2) }} each</p>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 pt-4 border-t space-y-2">
                    <div class="flex justify-between"><span>Subtotal:</span><span>${{ number_format($order->subtotal ?? 0, 2) }}</span></div>
                    <div class="flex justify-between"><span>Shipping:</span><span>${{ number_format($order->shipping_amount ?? 0, 2) }}</span></div>
                    <div class="flex justify-between"><span>Tax:</span><span>${{ number_format($order->tax_amount ?? 0, 2) }}</span></div>
                    <div class="flex justify-between font-bold text-lg"><span>Total:</span><span>${{ number_format($order->total_amount, 2) }}</span></div>
                </div>
            </div>
        </div>

        <!-- Order Info Sidebar -->
        <div class="space-y-6">
            <!-- Status Updates -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold mb-4">Order Status</h3>
                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="w-full px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                        <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                        <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Shipped</option>
                        <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Delivered</option>
                        <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </form>

                <h3 class="font-bold mt-4 mb-2">Payment Status</h3>
                <form action="{{ route('admin.orders.update-payment-status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <select name="payment_status" class="w-full px-3 py-2 border rounded-lg" onchange="this.form.submit()">
                        <option value="pending" {{ $order->payment_status == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $order->payment_status == 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="failed" {{ $order->payment_status == 'failed' ? 'selected' : '' }}>Failed</option>
                        <option value="refunded" {{ $order->payment_status == 'refunded' ? 'selected' : '' }}>Refunded</option>
                    </select>
                </form>
            </div>

            <!-- Customer Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold mb-3">Customer</h3>
                <p class="font-medium">{{ $order->user->name }}</p>
                <p class="text-sm text-gray-600">{{ $order->user->email }}</p>
            </div>

            <!-- Addresses -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold mb-3">Shipping Address</h3>
                <p class="text-sm">{{ $order->shipping_address }}</p>
            </div>
        </div>
    </div>
@endsection
