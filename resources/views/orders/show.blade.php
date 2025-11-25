<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order #{{ $order->order_number }} - NBA Jersey Store</title>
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
                    <a href="{{ route('orders.index') }}" class="hover:text-gray-300">My Orders</a>
                    @auth
                        <span class="text-gray-300">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-gray-300">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Order #{{ $order->order_number }}</h1>
                <p class="text-gray-600 mt-1">Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
            </div>
            <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-800">
                ← Back to Orders
            </a>
        </div>

        <!-- Order Status -->
        <div class="bg-white rounded-lg shadow p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <h3 class="font-medium text-gray-900 mb-2">Order Status</h3>
                    <span class="px-3 py-1 text-sm rounded-full 
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                        @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                        @elseif($order->status == 'delivered') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900 mb-2">Payment Status</h3>
                    <span class="px-3 py-1 text-sm rounded-full 
                        @if($order->payment_status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($order->payment_status == 'paid') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </div>
                <div>
                    <h3 class="font-medium text-gray-900 mb-2">Payment Method</h3>
                    <p class="text-gray-600">{{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Order Items -->
            <div class="lg:col-span-2">
                <div class="bg-white rounded-lg shadow p-6">
                    <h2 class="text-xl font-semibold mb-4">Order Items</h2>
                    <div class="space-y-4">
                        @foreach($order->items as $item)
                            <div class="flex gap-4 pb-4 border-b last:border-b-0">
                                <div class="w-20 h-20 bg-gray-50 rounded overflow-hidden flex-shrink-0">
                                    @if($item->jersey && $item->jersey->images->count() > 0)
                                        <img src="{{ asset($item->jersey->images->first()->image_path) }}" 
                                             alt="{{ $item->jersey_name }}"
                                             class="w-full h-full object-contain">
                                    @endif
                                </div>
                                <div class="flex-1">
                                    <h4 class="font-medium">{{ $item->jersey_name }}</h4>
                                    <p class="text-sm text-gray-600">{{ $item->jersey->team->name ?? 'N/A' }}</p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Size: {{ $item->size }} | Quantity: {{ $item->quantity }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="font-medium">${{ number_format($item->subtotal, 2) }}</p>
                                    <p class="text-sm text-gray-600">${{ number_format($item->unit_price, 2) }} each</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Summary -->
                    <div class="mt-6 pt-6 border-t">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal:</span>
                                <span class="font-medium">${{ number_format($order->subtotal ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping:</span>
                                <span class="font-medium">${{ number_format($order->shipping_amount ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax:</span>
                                <span class="font-medium">${{ number_format($order->tax_amount ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-lg font-bold border-t pt-2">
                                <span>Total:</span>
                                <span>${{ number_format($order->total_amount, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Information -->
            <div class="space-y-6">
                <!-- Shipping Information -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold mb-4">Shipping Address</h3>
                    <div class="text-sm text-gray-600 space-y-1">
                        <p class="font-medium text-gray-900">{{ $order->shipping_name }}</p>
                        <p>{{ $order->shipping_address }}</p>
                        <p>{{ $order->shipping_phone }}</p>
                        <p>{{ $order->shipping_email }}</p>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold mb-4">Order Timeline</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                            <div>
                                <p class="text-sm font-medium">Order Placed</p>
                                <p class="text-xs text-gray-600">{{ $order->created_at->format('M d, Y g:i A') }}</p>
                            </div>
                        </div>
                        
                        @if($order->status != 'pending')
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-blue-500 rounded-full mr-3"></div>
                                <div>
                                    <p class="text-sm font-medium">Order {{ ucfirst($order->status) }}</p>
                                    <p class="text-xs text-gray-600">{{ $order->updated_at->format('M d, Y g:i A') }}</p>
                                </div>
                            </div>
                        @endif

                        @if($order->payment_status == 'paid')
                            <div class="flex items-center">
                                <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                <div>
                                    <p class="text-sm font-medium">Payment Confirmed</p>
                                    <p class="text-xs text-gray-600">{{ $order->updated_at->format('M d, Y g:i A') }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Actions -->
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="font-semibold mb-4">Need Help?</h3>
                    <div class="space-y-3">
                        <a href="{{ route('jerseys.index') }}" 
                           class="block w-full bg-blue-600 text-white text-center py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                            Continue Shopping
                        </a>
                        <button class="block w-full bg-gray-100 text-gray-700 text-center py-2 px-4 rounded-lg hover:bg-gray-200 transition">
                            Contact Support
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
