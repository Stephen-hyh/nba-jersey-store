<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $jersey->name }} - NBA Jersey Store</title>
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

    <!-- Breadcrumb -->
    <div class="bg-white border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-4">
                    <li>
                        <a href="{{ route('home') }}" class="text-gray-500 hover:text-gray-700">Home</a>
                    </li>
                    <li>
                        <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </li>
                    <li>
                        <a href="{{ route('jerseys.index') }}" class="text-gray-500 hover:text-gray-700">Jerseys</a>
                    </li>
                    <li>
                        <svg class="flex-shrink-0 h-5 w-5 text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </li>
                    <li class="text-gray-900 font-medium">{{ $jersey->name }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <svg class="fill-current h-6 w-6 text-green-500 cursor-pointer" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none'">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                    <svg class="fill-current h-6 w-6 text-red-500 cursor-pointer" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" onclick="this.parentElement.parentElement.style.display='none'">
                        <title>Close</title>
                        <path d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.152 2.758 3.15a1.2 1.2 0 0 1 0 1.698z"/>
                    </svg>
                </span>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Validation Error!</strong>
                <ul class="mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Product Details -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-5 gap-8 lg:gap-12">
            <!-- Product Images - Takes 3 columns -->
            <div class="lg:col-span-3">
            <!-- Product Images -->
            <div class="space-y-4">
                <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                    @if($jersey->images->count() > 0)
                        <img src="{{ asset($jersey->images->first()->image_path) }}" 
                             alt="{{ $jersey->name }}"
                             class="w-full h-auto max-h-[600px] object-contain bg-gray-50">
                    @else
                        <div class="w-full h-96 flex items-center justify-center bg-gray-100">
                            <svg class="w-24 h-24 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                
                <!-- Thumbnail Images -->
                @if($jersey->images->count() > 1)
                    <div class="grid grid-cols-4 gap-3">
                        @foreach($jersey->images->take(4) as $image)
                            <div class="bg-white rounded-lg shadow border overflow-hidden cursor-pointer hover:shadow-md transition-shadow">
                                <img src="{{ asset($image->image_path) }}" 
                                     alt="{{ $jersey->name }}"
                                     class="w-full h-20 object-contain bg-gray-50">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            </div>

            <!-- Product Info - Takes 2 columns -->
            <div class="lg:col-span-2 space-y-6">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ $jersey->name }}</h1>
                    <p class="text-lg text-gray-600 mt-2">{{ $jersey->team->name }}</p>
                    @if($jersey->player)
                        <p class="text-md text-gray-500">#{{ $jersey->player->jersey_number }} {{ $jersey->player->name }}</p>
                    @endif
                </div>

                <!-- Price -->
                <div class="flex items-center space-x-4">
                    @if($jersey->sale_price)
                        <span class="text-3xl font-bold text-green-600">${{ number_format($jersey->sale_price, 2) }}</span>
                        <span class="text-xl text-gray-500 line-through">${{ number_format($jersey->price, 2) }}</span>
                        <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-sm font-medium">
                            Save ${{ number_format($jersey->price - $jersey->sale_price, 2) }}
                        </span>
                    @else
                        <span class="text-3xl font-bold text-gray-900">${{ number_format($jersey->price, 2) }}</span>
                    @endif
                </div>

                <!-- Product Details -->
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-900">SKU:</span>
                            <span class="text-gray-600">{{ $jersey->sku }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-900">Brand:</span>
                            <span class="text-gray-600">{{ $jersey->brand }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-900">Edition:</span>
                            <span class="text-gray-600">{{ $jersey->edition }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-900">Season:</span>
                            <span class="text-gray-600">{{ $jersey->season }}</span>
                        </div>
                    </div>
                </div>

                <!-- Stock Status -->
                <div class="flex items-center space-x-2">
                    @if($jersey->stock_quantity > 0)
                        <span class="flex items-center text-green-600">
                            <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                            </svg>
                            In Stock ({{ $jersey->stock_quantity }} available)
                        </span>
                    @else
                        <span class="flex items-center text-red-600">
                            <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                            </svg>
                            Out of Stock
                        </span>
                    @endif
                </div>


                <!-- Add to Cart -->
                <div class="space-y-4">
                    @if($jersey->stock_quantity > 0)
                        <form action="{{ route('cart.add', $jersey) }}" method="POST" id="addToCartForm">
                            @csrf
                            
                            <!-- Size Selection (if available) -->
                            @if($jersey->sizes && $jersey->sizes->count() > 0)
                                <div class="mb-4">
                                    <label class="block text-sm font-medium text-gray-900 mb-2">Size *</label>
                                    <div class="grid grid-cols-4 gap-2">
                                        @foreach($jersey->sizes as $size)
                                            <label class="relative">
                                                <input type="radio" name="size" value="{{ $size->size }}" required 
                                                       class="sr-only peer">
                                                <div class="border border-gray-300 rounded-md py-2 px-3 text-sm font-medium text-gray-900 text-center cursor-pointer hover:bg-gray-50 peer-checked:bg-blue-600 peer-checked:text-white peer-checked:border-blue-600">
                                                    {{ $size->size }}
                                                </div>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <input type="hidden" name="size" value="ONE SIZE">
                                <div class="mb-4">
                                    <p class="text-sm text-gray-600">Size: One Size Fits All</p>
                                </div>
                            @endif
                            
                            <!-- Quantity Selection -->
                            <div class="space-y-4">
                                <div class="flex items-center space-x-4">
                                    <div class="flex items-center border border-gray-300 rounded-md">
                                        <button type="button" onclick="decreaseQuantity()" class="px-3 py-2 text-gray-600 hover:text-gray-800">-</button>
                                        <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $jersey->stock_quantity }}" 
                                               class="w-16 text-center border-0 focus:ring-0" readonly>
                                        <button type="button" onclick="increaseQuantity()" class="px-3 py-2 text-gray-600 hover:text-gray-800">+</button>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="grid grid-cols-2 gap-3">
                                    <button type="submit" class="bg-blue-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 transition">
                                        <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.5 6M7 13l-1.5 6m0 0h9M17 21a2 2 0 100-4 2 2 0 000 4zm-8 0a2 2 0 100-4 2 2 0 000 4z"></path>
                                        </svg>
                                        Add to Cart
                                    </button>
                                    @auth
                                        <button type="button" onclick="submitBuyNow()" class="bg-green-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition">
                                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                            </svg>
                                            Buy Now
                                        </button>
                                    @else
                                        <a href="{{ route('login') }}" class="bg-green-600 text-white py-3 px-6 rounded-lg font-medium hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 transition text-center block">
                                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                            </svg>
                                            Login to Buy Now
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </form>
                    @else
                        <button disabled class="w-full bg-gray-300 text-gray-500 py-3 px-6 rounded-lg font-medium cursor-not-allowed">
                            <svg class="w-5 h-5 mr-2 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                            Out of Stock
                        </button>
                    @endif
                </div>

                <!-- Description -->
                @if($jersey->description)
                    <div class="border-t pt-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Description</h3>
                        <p class="text-gray-600">{{ $jersey->description }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Reviews Section -->
        <div class="mt-16 border-t pt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-8">Customer Reviews</h2>
            
            <!-- Write a Review -->
            @auth
                @php
                    $userReview = $jersey->reviews->where('user_id', auth()->id())->first();
                    $hasPurchased = App\Models\Order::where('user_id', auth()->id())
                                                    ->whereHas('items', function($query) use ($jersey) {
                                                        $query->where('jersey_id', $jersey->id);
                                                    })
                                                    ->where('payment_status', 'paid')
                                                    ->exists();
                @endphp
                
                @if(!$userReview)
                    <div class="bg-white p-6 rounded-lg shadow mb-8">
                        <h3 class="text-lg font-semibold mb-4">Write a Review</h3>
                        <form action="{{ route('reviews.store', $jersey) }}" method="POST">
                            @csrf
                            
                            <!-- Rating -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Rating *</label>
                                <div class="flex items-center space-x-1" id="ratingStars">
                                    @for($i = 1; $i <= 5; $i++)
                                        <label class="cursor-pointer rating-star" data-rating="{{ $i }}">
                                            <input type="radio" name="rating" value="{{ $i }}" class="sr-only" required>
                                            <svg class="w-8 h-8 text-gray-300 hover:text-yellow-400 transition star-icon" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        </label>
                                    @endfor
                                </div>
                            </div>
                            
                            <!-- Title -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Review Title (Optional)</label>
                                <input type="text" name="title" maxlength="100" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Sum up your experience">
                            </div>
                            
                            <!-- Comment -->
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-700 mb-2">Your Review *</label>
                                <textarea name="comment" rows="4" required maxlength="1000" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Tell us about your experience with this product"></textarea>
                            </div>
                            
                            @if($hasPurchased)
                                <p class="text-sm text-green-600 mb-4">
                                    <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Verified Purchase
                                </p>
                            @endif
                            
                            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition">
                                Submit Review
                            </button>
                        </form>
                    </div>
                @endif
            @else
                <div class="bg-gray-50 border border-gray-200 p-4 rounded-lg mb-8">
                    <p class="text-gray-700">
                        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 font-medium">Log in</a> to write a review
                    </p>
                </div>
            @endauth
            
            <!-- Reviews List -->
            @if($jersey->reviews->where('is_approved', true)->count() > 0)
                <div class="space-y-6">
                    @foreach($jersey->reviews->where('is_approved', true)->sortByDesc('created_at')->take(10) as $review)
                        <div class="bg-white p-6 rounded-lg shadow">
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-center space-x-4">
                                    <h4 class="font-medium text-gray-900">{{ $review->user->name }}</h4>
                                    @if($review->is_verified_purchase)
                                        <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded">Verified Purchase</span>
                                    @endif
                                    <div class="flex items-center">
                                        @for($i = 1; $i <= 5; $i++)
                                            <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20">
                                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                            </svg>
                                        @endfor
                                    </div>
                                </div>
                                <span class="text-sm text-gray-500">{{ $review->created_at->format('M d, Y') }}</span>
                            </div>
                            @if($review->title)
                                <h5 class="font-semibold text-gray-900 mb-2">{{ $review->title }}</h5>
                            @endif
                            <p class="text-gray-600">{{ $review->comment }}</p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-500 text-center py-8">No reviews yet. Be the first to review this product!</p>
            @endif
        </div>

        <!-- Related Products -->
        @if($relatedJerseys->count() > 0)
            <div class="mt-16 border-t pt-16">
                <h2 class="text-2xl font-bold text-gray-900 mb-8">Related Jerseys</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    @foreach($relatedJerseys as $relatedJersey)
                        <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                            <a href="{{ route('jerseys.show', $relatedJersey) }}">
                                <div class="bg-gray-50 p-4">
                                    @if($relatedJersey->images->count() > 0)
                                        <img src="{{ asset($relatedJersey->images->first()->image_path) }}" 
                                             alt="{{ $relatedJersey->name }}"
                                             class="w-full h-48 object-contain">
                                    @else
                                        <div class="w-full h-48 bg-gray-100 flex items-center justify-center rounded">
                                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                    @endif
                                </div>
                                <div class="p-4">
                                    <h3 class="font-medium text-gray-900">{{ $relatedJersey->name }}</h3>
                                    <p class="text-sm text-gray-600">{{ $relatedJersey->team->name }}</p>
                                    <div class="mt-2">
                                        @if($relatedJersey->sale_price)
                                            <span class="text-lg font-bold text-green-600">${{ number_format($relatedJersey->sale_price, 2) }}</span>
                                            <span class="text-sm text-gray-500 line-through ml-2">${{ number_format($relatedJersey->price, 2) }}</span>
                                        @else
                                            <span class="text-lg font-bold text-gray-900">${{ number_format($relatedJersey->price, 2) }}</span>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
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

    <script>
        // Quantity controls
        function increaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const maxValue = parseInt(quantityInput.getAttribute('max'));
            
            if (currentValue < maxValue) {
                quantityInput.value = currentValue + 1;
            }
        }

        function decreaseQuantity() {
            const quantityInput = document.getElementById('quantity');
            const currentValue = parseInt(quantityInput.value);
            const minValue = parseInt(quantityInput.getAttribute('min'));
            
            if (currentValue > minValue) {
                quantityInput.value = currentValue - 1;
            }
        }

        // Rating stars interaction
        document.addEventListener('DOMContentLoaded', function() {
            const ratingStars = document.querySelectorAll('.rating-star');
            
            ratingStars.forEach((star, index) => {
                star.addEventListener('click', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    
                    // Check the corresponding radio button
                    const radioInput = this.querySelector('input[type="radio"]');
                    if (radioInput) {
                        radioInput.checked = true;
                    }
                    
                    // Update all stars
                    ratingStars.forEach((s, i) => {
                        const icon = s.querySelector('.star-icon');
                        if (i < rating) {
                            icon.classList.remove('text-gray-300');
                            icon.classList.add('text-yellow-400');
                        } else {
                            icon.classList.remove('text-yellow-400');
                            icon.classList.add('text-gray-300');
                        }
                    });
                });
                
                // Hover effect
                star.addEventListener('mouseenter', function() {
                    const rating = parseInt(this.getAttribute('data-rating'));
                    
                    ratingStars.forEach((s, i) => {
                        const icon = s.querySelector('.star-icon');
                        if (i < rating) {
                            icon.classList.add('text-yellow-400');
                        }
                    });
                });
            });
            
            // Reset on mouse leave
            const ratingContainer = document.getElementById('ratingStars');
            if (ratingContainer) {
                ratingContainer.addEventListener('mouseleave', function() {
                    const checkedInput = document.querySelector('input[name="rating"]:checked');
                    const selectedRating = checkedInput ? parseInt(checkedInput.value) : 0;
                    
                    ratingStars.forEach((s, i) => {
                        const icon = s.querySelector('.star-icon');
                        if (i < selectedRating) {
                            icon.classList.remove('text-gray-300');
                            icon.classList.add('text-yellow-400');
                        } else {
                            icon.classList.remove('text-yellow-400');
                            icon.classList.add('text-gray-300');
                        }
                    });
                });
            }
        });

        // Buy Now function - create separate form for better reliability
        function submitBuyNow() {
            const originalForm = document.getElementById('addToCartForm');
            
            // Check if size is selected (if required)
            const sizeInputs = originalForm.querySelectorAll('input[name="size"]');
            let sizeSelected = false;
            let selectedSize = 'ONE SIZE';
            
            if (sizeInputs.length > 1) { // Radio buttons exist
                const checkedSize = Array.from(sizeInputs).find(input => input.checked);
                if (!checkedSize) {
                    alert('Please select a size');
                    return;
                }
                selectedSize = checkedSize.value;
                sizeSelected = true;
            } else if (sizeInputs.length === 1) {
                selectedSize = sizeInputs[0].value;
            }
            
            // Get quantity
            const quantity = document.getElementById('quantity').value;
            
            // Show loading state
            const buyNowButton = document.querySelector('button[onclick="submitBuyNow()"]');
            const originalText = buyNowButton.innerHTML;
            buyNowButton.disabled = true;
            buyNowButton.innerHTML = `
                <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing...
            `;
            
            // Create a new form for Buy Now
            const buyNowForm = document.createElement('form');
            buyNowForm.method = 'POST';
            buyNowForm.action = '{{ route("checkout.buyNow", $jersey) }}';
            
            // Add CSRF token
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = document.querySelector('input[name="_token"]').value;
            buyNowForm.appendChild(csrfToken);
            
            // Add size
            const sizeInput = document.createElement('input');
            sizeInput.type = 'hidden';
            sizeInput.name = 'size';
            sizeInput.value = selectedSize;
            buyNowForm.appendChild(sizeInput);
            
            // Add quantity
            const quantityInput = document.createElement('input');
            quantityInput.type = 'hidden';
            quantityInput.name = 'quantity';
            quantityInput.value = quantity;
            buyNowForm.appendChild(quantityInput);
            
            // Add form to page and submit
            document.body.appendChild(buyNowForm);
            buyNowForm.submit();
        }

        // Form submission with loading state
        document.addEventListener('DOMContentLoaded', function() {
            const addToCartForm = document.getElementById('addToCartForm');
            if (addToCartForm) {
                addToCartForm.addEventListener('submit', function(e) {
                    // Check if size is selected (if required)
                    const sizeInputs = this.querySelectorAll('input[name="size"]');
                    let sizeSelected = false;
                    
                    if (sizeInputs.length > 1) { // Radio buttons exist
                        sizeSelected = Array.from(sizeInputs).some(input => input.checked);
                        if (!sizeSelected) {
                            e.preventDefault();
                            alert('Please select a size');
                            return false;
                        }
                    }
                    
                    const submitButton = this.querySelector('button[type="submit"]');
                    const originalText = submitButton.innerHTML;
                    
                    // Show loading state
                    submitButton.disabled = true;
                    submitButton.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Adding to Cart...
                    `;
                    
                    // Reset button after 5 seconds if form doesn't submit
                    setTimeout(() => {
                        submitButton.disabled = false;
                        submitButton.innerHTML = originalText;
                    }, 5000);
                });
            }
        });
    </script>
</body>
</html>
