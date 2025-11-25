<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders - NBA Jersey Store</title>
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
                    <a href="{{ route('orders.index') }}" class="text-blue-400">My Orders</a>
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

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-4xl font-bold">My Orders</h1>
                    <p class="mt-2">Track your order history and status</p>
                </div>
                <button onclick="window.location.reload()" class="bg-white bg-opacity-20 hover:bg-opacity-30 text-white px-4 py-2 rounded-lg transition">
                    <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                    </svg>
                    Refresh Status
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Success/Error Messages -->
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        @if($orders->count() > 0)
            <div class="space-y-6">
                @foreach($orders as $order)
                    <div class="bg-white rounded-lg shadow overflow-hidden">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <div>
                                    <h3 class="text-lg font-semibold">Order #{{ $order->order_number }}</h3>
                                    <p class="text-gray-600">Placed on {{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold">${{ number_format($order->total_amount, 2) }}</p>
                                    <div class="flex gap-2 mt-2">
                                        <span class="px-3 py-1 text-xs rounded-full 
                                            @if($order->status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->status == 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-800
                                            @elseif($order->status == 'delivered') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($order->status) }}
                                        </span>
                                        <span class="px-3 py-1 text-xs rounded-full 
                                            @if($order->payment_status == 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->payment_status == 'paid') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($order->payment_status) }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items Preview -->
                            <div class="border-t pt-4">
                                <div class="flex items-center gap-4 mb-4">
                                    @foreach($order->items->take(3) as $item)
                                        <div class="flex items-center gap-3">
                                            <div class="w-12 h-12 bg-gray-50 rounded overflow-hidden flex-shrink-0">
                                                @if($item->jersey && $item->jersey->images->count() > 0)
                                                    <img src="{{ asset($item->jersey->images->first()->image_path) }}" 
                                                         alt="{{ $item->jersey_name }}"
                                                         class="w-full h-full object-contain">
                                                @endif
                                            </div>
                                            <div>
                                                <p class="font-medium text-sm">{{ $item->jersey_name }}</p>
                                                <p class="text-xs text-gray-600">Qty: {{ $item->quantity }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                    @if($order->items->count() > 3)
                                        <span class="text-gray-500 text-sm">+{{ $order->items->count() - 3 }} more items</span>
                                    @endif
                                </div>

                                <div class="flex justify-between items-center">
                                    <div class="text-sm text-gray-600">
                                        <p><strong>Items:</strong> {{ $order->items->sum('quantity') }}</p>
                                        <p><strong>Payment:</strong> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                                    </div>
                                    <a href="{{ route('orders.show', $order) }}" 
                                       class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                                        View Details
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <svg class="mx-auto h-24 w-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                </svg>
                <h3 class="mt-4 text-lg font-medium text-gray-900">No orders yet</h3>
                <p class="mt-2 text-gray-600">You haven't placed any orders yet. Start shopping to see your orders here!</p>
                <div class="mt-6">
                    <a href="{{ route('jerseys.index') }}" 
                       class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
                        Start Shopping
                    </a>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
