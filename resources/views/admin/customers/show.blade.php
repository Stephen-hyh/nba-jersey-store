@extends('layouts.admin')

@section('title', 'Customer Details')
@section('header', $customer->name)

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold">{{ $customer->name }}</h2>
            <p class="text-gray-600">{{ $customer->email }}</p>
        </div>
        <a href="{{ route('admin.customers.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Customers</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Customer Info -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold mb-4">Customer Information</h3>
                <div class="space-y-3">
                    <div>
                        <p class="text-sm text-gray-600">Customer ID</p>
                        <p class="font-medium">#{{ $customer->id }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Email</p>
                        <p class="font-medium">{{ $customer->email }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Rewards Points</p>
                        <p class="font-bold text-yellow-600">{{ $customer->fan_rewards_points ?? 0 }} points</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600">Member Since</p>
                        <p class="font-medium">{{ $customer->created_at->format('F d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold mb-4">Statistics</h3>
                <div class="space-y-3">
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Orders</span>
                        <span class="font-bold">{{ $customer->orders->count() }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600">Total Spent</span>
                        <span class="font-bold">${{ number_format($customer->orders->sum('total_amount'), 2) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Orders -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="font-bold mb-4">Recent Orders</h3>
                @if($customer->orders->count() > 0)
                    <div class="space-y-4">
                        @foreach($customer->orders as $order)
                            <div class="border rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-medium">Order #{{ $order->order_number }}</p>
                                        <p class="text-sm text-gray-600">{{ $order->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs rounded-full
                                        @if($order->status == 'delivered') bg-green-100 text-green-800
                                        @elseif($order->status == 'shipped') bg-blue-100 text-blue-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <span class="font-bold">${{ number_format($order->total_amount, 2) }}</span>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-800 text-sm">View Details →</a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-gray-500 text-center py-8">No orders yet</p>
                @endif
            </div>
        </div>
    </div>
@endsection
