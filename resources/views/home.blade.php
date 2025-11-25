<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NBA Jersey Store - Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-black text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-2xl font-bold">NBA STORE</h1>
                </div>
                <div class="flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="hover:text-gray-300">Home</a>
                    <a href="{{ route('jerseys.index') }}" class="hover:text-gray-300">Jerseys</a>
                    <a href="{{ route('cart.index') }}" class="hover:text-gray-300">Cart</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-gray-300">My Orders</a>
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-blue-600 px-3 py-1 rounded hover:bg-blue-700">Admin Panel</a>
                        @endif
                        <span class="text-gray-300">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="hover:text-gray-300">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hover:text-gray-300">Login</a>
                        <a href="{{ route('register') }}" class="hover:text-gray-300">Register</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="relative bg-cover bg-center bg-no-repeat text-white py-20" style="background-image: url('{{ asset('bj2.jpg') }}');">
        <!-- Overlay for better text readability -->
        <div class="absolute inset-0 bg-black bg-opacity-40"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl font-bold mb-4 drop-shadow-lg">Welcome to NBA Jersey Store</h1>
            <p class="text-xl mb-8 drop-shadow-md">Shop authentic NBA jerseys from your favorite teams and players</p>
            <a href="{{ route('jerseys.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                Shop Now
            </a>
        </div>
    </div>

    <!-- Categories Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <h2 class="text-3xl font-bold mb-8">Shop by Category</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @forelse($categories as $category)
                <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition text-center">
                    <h3 class="font-semibold text-lg">{{ $category->name }}</h3>
                    <p class="text-gray-600 text-sm mt-2">{{ $category->description }}</p>
                </div>
            @empty
                <div class="col-span-5 text-center text-gray-500">
                    No categories available
                </div>
            @endforelse
        </div>
    </div>

    <!-- Teams Section -->
    <div class="bg-gray-100 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold mb-8">Popular Teams</h2>
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
                @forelse($teams as $team)
                    <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition text-center">
                        <h3 class="font-semibold">{{ $team->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $team->conference }}</p>
                    </div>
                @empty
                    <div class="col-span-5 text-center text-gray-500">
                        No teams available
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Best-Selling Products Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="mb-8">
            <h2 class="text-3xl font-bold">Best-Selling Jerseys</h2>
            <p class="text-gray-600 mt-2">Top picks based on customer orders</p>
        </div>
        @if($featuredJerseys->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($featuredJerseys as $jersey)
                    <div class="bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden">
                        <!-- Jersey Image -->
                        <div class="relative bg-gray-50 p-4">
                            @if($jersey->images->count() > 0)
                                <img src="{{ asset($jersey->images->first()->image_path) }}" 
                                     alt="{{ $jersey->name }}"
                                     class="w-full h-64 object-contain">
                            @else
                                <div class="w-full h-64 flex items-center justify-center bg-gray-100 rounded">
                                    <svg class="w-20 h-20 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                </div>
                            @endif
                            @if(isset($jersey->total_sold) && $jersey->total_sold > 0)
                                <span class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-bold">
                                    🔥 {{ $jersey->total_sold }} Sold
                                </span>
                            @endif
                        </div>
                        
                        <!-- Jersey Info -->
                        <div class="p-4">
                            <h3 class="font-semibold text-lg mb-1">{{ $jersey->name }}</h3>
                            <p class="text-gray-600 text-sm">{{ $jersey->team->name }}</p>
                            @if($jersey->player)
                                <p class="text-gray-500 text-xs">{{ $jersey->player->name }}</p>
                            @endif
                            
                            <div class="mt-3 flex items-center justify-between">
                                <div>
                                    @if($jersey->sale_price)
                                        <span class="text-lg font-bold text-green-600">${{ number_format($jersey->sale_price, 2) }}</span>
                                        <span class="text-sm text-gray-500 line-through ml-2">${{ number_format($jersey->price, 2) }}</span>
                                    @else
                                        <span class="text-lg font-bold">${{ number_format($jersey->price, 2) }}</span>
                                    @endif
                                </div>
                            </div>
                            
                            <a href="{{ route('jerseys.show', $jersey) }}" 
                               class="mt-4 block w-full bg-blue-600 text-white text-center py-2 rounded-lg hover:bg-blue-700 transition">
                                View Details
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-gray-50 border border-gray-200 rounded-lg p-8 text-center">
                <p class="text-gray-600">
                    <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    No jerseys available at the moment. Check back soon!
                </p>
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
