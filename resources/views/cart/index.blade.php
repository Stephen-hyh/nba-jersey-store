<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart - NBA Jersey Store</title>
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
                    <a href="{{ route('cart.index') }}" class="text-blue-400">Cart</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-gray-300">My Orders</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hover:text-gray-300">Admin</a>
                        @endif
                        <a href="{{ route('dashboard') }}" class="hover:text-gray-300">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-gray-300">Login</a>
                        <a href="{{ route('register') }}" class="hover:text-gray-300">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-4xl font-bold">Shopping Cart</h1>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($cart && $cart->items->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6 border-b">
                            <h2 class="text-2xl font-semibold">Cart Items ({{ $cart->items->count() }})</h2>
                        </div>
                        
                        <div class="divide-y">
                            @foreach($cart->items as $item)
                                <div class="p-6 flex gap-4">
                                    <!-- Product Image -->
                                    <div class="w-24 h-24 bg-gray-50 rounded flex-shrink-0 overflow-hidden">
                                        @if($item->jersey->images->count() > 0)
                                            <img src="{{ asset($item->jersey->images->first()->image_path) }}" 
                                                 alt="{{ $item->jersey->name }}"
                                                 class="w-full h-full object-contain">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center bg-gray-200">
                                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="flex-1">
                                        <h3 class="font-semibold text-lg">{{ $item->jersey->name }}</h3>
                                        <p class="text-gray-600">{{ $item->jersey->team->name }}</p>
                                        <p class="text-sm text-gray-500 mt-1">Size: {{ $item->size }}</p>
                                        <p class="text-lg font-bold mt-2">${{ number_format($item->price, 2) }}</p>
                                        
                                        <!-- Quantity & Remove -->
                                        <div class="flex items-center gap-4 mt-4">
                                            <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label class="text-sm text-gray-600">Qty:</label>
                                                <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="10"
                                                    class="w-20 px-3 py-1 border rounded focus:ring-2 focus:ring-blue-500">
                                                <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Update</button>
                                            </form>
                                            
                                            <form method="POST" action="{{ route('cart.remove', $item) }}" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Remove</button>
                                            </form>
                                        </div>
                                    </div>
                                    
                                    <!-- Subtotal -->
                                    <div class="text-right">
                                        <p class="text-lg font-bold">${{ number_format($item->subtotal, 2) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- Continue Shopping -->
                    <div class="mt-4">
                        <a href="{{ route('jerseys.index') }}" class="text-blue-600 hover:text-blue-800">
                            ← Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-lg shadow p-6 sticky top-4">
                        <h2 class="text-xl font-semibold mb-4">Order Summary</h2>
                        
                        <div class="space-y-3 border-b pb-4 mb-4">
                            <div class="flex justify-between">
                                <span class="text-gray-600">Subtotal</span>
                                <span class="font-semibold">${{ number_format($cart->total ?? 0, 2) }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Shipping</span>
                                <span class="font-semibold">FREE</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-600">Tax</span>
                                <span class="font-semibold">${{ number_format(($cart->total ?? 0) * 0.1, 2) }}</span>
                            </div>
                        </div>
                        
                        <div class="flex justify-between text-lg font-bold mb-6">
                            <span>Total</span>
                            <span>${{ number_format(($cart->total ?? 0) * 1.1, 2) }}</span>
                        </div>
                        
                        @auth
                            <a href="{{ route('checkout.index') }}" class="block w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 text-center mb-3">
                                Proceed to Checkout
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 text-center mb-3">
                                Login to Checkout
                            </a>
                        @endauth
                        
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full border border-gray-300 text-gray-700 py-3 rounded-lg hover:bg-gray-50"
                                onclick="return confirm('Are you sure you want to clear your cart?')">
                                Clear Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart -->
            <div class="bg-white rounded-lg shadow p-12 text-center">
                <div class="text-6xl mb-4">🛒</div>
                <h2 class="text-2xl font-semibold mb-2">Your Cart is Empty</h2>
                <p class="text-gray-600 mb-6">Looks like you haven't added any jerseys to your cart yet.</p>
                <a href="{{ route('jerseys.index') }}" class="inline-block bg-blue-600 text-white px-8 py-3 rounded-lg hover:bg-blue-700">
                    Start Shopping
                </a>
            </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-black text-white py-8 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; 2025 NBA Jersey Store. All rights reserved.</p>
            <p class="text-gray-400 mt-2">Built with Laravel 11 & TailwindCSS</p>
        </div>
    </footer>
</body>
</html>
