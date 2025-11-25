<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop Jerseys - NBA Jersey Store</title>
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
                    <a href="{{ route('jerseys.index') }}" class="text-blue-400">Jerseys</a>
                    <a href="{{ route('cart.index') }}" class="hover:text-gray-300">Cart</a>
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
            <h1 class="text-4xl font-bold mb-4">Shop NBA Jerseys</h1>
            <p class="text-xl">Discover authentic jerseys from your favorite teams and players</p>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filters Sidebar -->
            <div class="lg:w-1/4">
                <div class="bg-white rounded-lg shadow p-6">
                    <h3 class="text-lg font-semibold mb-4">Filters</h3>
                    
                    <form method="GET" action="{{ route('jerseys.index') }}">
                        <!-- Search -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                placeholder="Search jerseys..."
                                autocomplete="off"
                                spellcheck="false"
                                autocapitalize="off"
                                autocorrect="off">
                        </div>

                        <!-- Teams -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Team</label>
                            <select name="team" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">All Teams</option>
                                @foreach($teams as $team)
                                    <option value="{{ $team->id }}" {{ request('team') == $team->id ? 'selected' : '' }}>
                                        {{ $team->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Categories -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select name="category" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">All Categories</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Edition -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Edition</label>
                            <select name="edition" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">All Editions</option>
                                <option value="Icon" {{ request('edition') == 'Icon' ? 'selected' : '' }}>Icon</option>
                                <option value="Statement" {{ request('edition') == 'Statement' ? 'selected' : '' }}>Statement</option>
                                <option value="City" {{ request('edition') == 'City' ? 'selected' : '' }}>City</option>
                                <option value="Classic" {{ request('edition') == 'Classic' ? 'selected' : '' }}>Classic</option>
                            </select>
                        </div>

                        <!-- Price Range -->
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Price Range</label>
                            <div class="flex gap-2">
                                <input type="number" name="min_price" value="{{ request('min_price') }}" 
                                    class="w-1/2 px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                    placeholder="Min">
                                <input type="number" name="max_price" value="{{ request('max_price') }}" 
                                    class="w-1/2 px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                                    placeholder="Max">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2">
                            <button type="submit" class="bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                                Apply Filters
                            </button>
                            <a href="{{ route('jerseys.index') }}" class="bg-gray-500 text-white py-2 rounded-lg hover:bg-gray-600 text-center flex items-center justify-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                </svg>
                                Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:w-3/4">
                <!-- Sort Options -->
                <div class="flex justify-between items-center mb-6">
                    <p class="text-gray-600">{{ $jerseys->total() }} jerseys found</p>
                    <form method="GET" action="{{ route('jerseys.index') }}" class="flex items-center gap-2">
                        @foreach(request()->except('sort') as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach
                        <label class="text-sm text-gray-600">Sort by:</label>
                        <select name="sort" onchange="this.form.submit()" 
                            class="px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Most Popular</option>
                        </select>
                    </form>
                </div>

                <!-- Products Grid -->
                @if($jerseys->count() > 0)
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach($jerseys as $jersey)
                            <div class="bg-white rounded-lg shadow hover:shadow-xl transition overflow-hidden">
                                <!-- Product Image -->
                                <div class="bg-gray-50 p-4">
                                    @if($jersey->images->count() > 0)
                                        <img src="{{ asset($jersey->images->first()->image_path) }}" alt="{{ $jersey->name }}" 
                                             class="w-full h-64 object-contain">
                                    @else
                                        <div class="w-full h-64 flex items-center justify-center bg-gray-100 rounded">
                                            <div class="text-center text-gray-500">
                                                <svg class="w-16 h-16 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                </svg>
                                                <p class="text-sm">No Image</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="p-4">
                                    <h3 class="font-semibold text-lg mb-2">{{ $jersey->name }}</h3>
                                    <p class="text-gray-600 mb-2">{{ $jersey->team->name }}</p>
                                    @if($jersey->player)
                                        <p class="text-sm text-gray-500 mb-2">{{ $jersey->player->name }} #{{ $jersey->player->jersey_number }}</p>
                                    @endif
                                    
                                    <div class="flex items-center justify-between">
                                        <div>
                                            @if($jersey->sale_price)
                                                <span class="text-2xl font-bold text-green-600">${{ number_format($jersey->sale_price, 2) }}</span>
                                                <span class="text-lg text-gray-500 line-through ml-2">${{ number_format($jersey->price, 2) }}</span>
                                            @else
                                                <span class="text-2xl font-bold">${{ number_format($jersey->price, 2) }}</span>
                                            @endif
                                        </div>
                                        
                                        @if($jersey->is_featured)
                                            <span class="bg-yellow-100 text-yellow-800 text-xs px-2 py-1 rounded-full">Featured</span>
                                        @endif
                                    </div>
                                    
                                    <div class="mt-4">
                                        <a href="{{ route('jerseys.show', $jersey) }}" 
                                            class="w-full bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 text-center block">
                                            View Details
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="mt-8">
                        {{ $jerseys->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-8 text-center">
                        <div class="text-6xl mb-4">🏀</div>
                        <h3 class="text-xl font-semibold text-yellow-800 mb-2">No Jerseys Found</h3>
                        <p class="text-yellow-600 mb-4">We couldn't find any jerseys matching your criteria.</p>
                        <a href="{{ route('jerseys.index') }}" class="text-blue-600 hover:text-blue-800">Clear all filters</a>
                    </div>
                @endif
            </div>
        </div>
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
