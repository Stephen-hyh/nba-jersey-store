<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Success - NBA Jersey Store</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-black text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-2xl font-bold">NBA STORE</a>
                </div>
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="hover:text-gray-300">Home</a>
                    <a href="{{ route('jerseys.index') }}" class="hover:text-gray-300">Jerseys</a>
                    <a href="{{ route('cart.index') }}" class="hover:text-gray-300">Cart</a>
                    @auth
                        <span class="text-gray-300">{{ auth()->user()->name }}</span>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <!-- Success Message -->
        <div class="text-center mb-8">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 mb-4">
                <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Order Placed Successfully!</h1>
            <p class="text-gray-600">Thank you for your purchase. Your order has been received and is being processed.</p>
        </div>

        <!-- Order Details -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="px-6 py-4 bg-gray-50 border-b">
                <h2 class="text-xl font-semibold">Order Details</h2>
            </div>
            
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Order Information</h3>
                        <dl class="space-y-1 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Order Number:</dt>
                                <dd class="font-medium">{{ $order->order_number }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Order Date:</dt>
                                <dd>{{ $order->created_at->format('M d, Y') }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Status:</dt>
                                <dd>
                                    <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Payment Method:</dt>
                                <dd>{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</dd>
                            </div>
                        </dl>
                    </div>
                    
                    <div>
                        <h3 class="font-medium text-gray-900 mb-2">Shipping Address</h3>
                        <div class="text-sm text-gray-600">
                            <p class="font-medium text-gray-900">{{ $order->shipping_name }}</p>
                            <p>{{ $order->shipping_address }}</p>
                            <p>{{ $order->shipping_city }}, {{ $order->shipping_state }} {{ $order->shipping_zip }}</p>
                            <p>{{ $order->shipping_phone }}</p>
                            <p>{{ $order->shipping_email }}</p>
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="border-t pt-6">
                    <h3 class="font-medium text-gray-900 mb-4">Order Items</h3>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex items-center gap-4">
                                <div class="w-16 h-16 bg-gray-50 rounded overflow-hidden flex-shrink-0">
                                    @if($item->jersey->images->count() > 0)
                                        <img src="{{ asset($item->jersey->images->first()->image_path) }}" 
                                             alt="{{ $item->jersey->name }}"
                                             class="w-full h-full object-contain">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-medium">{{ $item->jersey_name ?? $item->jersey->name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $item->jersey->team->name ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-500">Size: {{ $item->size }} | Quantity: {{ $item->quantity }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium">${{ number_format($item->subtotal, 2) }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="border-t pt-6 mt-6">
                    <div class="max-w-sm ml-auto">
                        <dl class="space-y-2">
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Subtotal:</dt>
                                <dd class="font-medium">${{ number_format($order->subtotal, 2) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Shipping:</dt>
                                <dd class="font-medium">${{ number_format($order->shipping_amount, 2) }}</dd>
                            </div>
                            <div class="flex justify-between">
                                <dt class="text-gray-600">Tax:</dt>
                                <dd class="font-medium">${{ number_format($order->tax_amount, 2) }}</dd>
                            </div>
                            <div class="flex justify-between text-lg font-bold border-t pt-2">
                                <dt>Total:</dt>
                                <dd>${{ number_format($order->total_amount, 2) }}</dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="mt-8 text-center space-x-4">
            <a href="{{ route('orders.show', $order) }}" class="bg-green-600 text-white px-6 py-3 rounded-lg hover:bg-green-700 inline-block">
                View Order Details
            </a>
            <a href="{{ route('orders.index') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 inline-block">
                My Orders
            </a>
            <a href="{{ route('jerseys.index') }}" class="bg-gray-500 text-white px-6 py-3 rounded-lg hover:bg-gray-600 inline-block">
                Continue Shopping
            </a>
        </div>
    </div>
</body>
</html>
