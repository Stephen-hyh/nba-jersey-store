<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);
            if (strlen($search) <= 100) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNotNull('email_verified_at');
            } elseif ($request->status === 'inactive') {
                $query->whereNull('email_verified_at');
            }
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['id', 'name', 'email', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('id', 'asc');
        }

        $customers = $query->withCount('orders')->paginate(20);

        return view('admin.customers.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,admin,super_admin',
            'fan_rewards_points' => 'nullable|integer|min:0',
        ]);

        $validated['password'] = bcrypt($validated['password']);
        $validated['fan_rewards_points'] = $validated['fan_rewards_points'] ?? 0;

        User::create($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'User created successfully!');
    }

    public function show(User $customer)
    {
        $customer->load(['orders' => function($query) {
            $query->latest()->take(10);
        }]);
        
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(User $customer)
    {
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $customer->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:customer,admin,super_admin',
            'fan_rewards_points' => 'nullable|integer|min:0',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = bcrypt($validated['password']);
        } else {
            unset($validated['password']);
        }

        $validated['fan_rewards_points'] = $validated['fan_rewards_points'] ?? 0;

        $customer->update($validated);

        return redirect()->route('admin.customers.index')
            ->with('success', 'User updated successfully!');
    }

    public function destroy(User $customer)
    {
        // Prevent deletion of admin and super_admin accounts
        if (in_array($customer->role, ['admin', 'super_admin'])) {
            return redirect()->back()->with('error', 'Cannot delete administrator accounts!');
        }

        // Prevent self-deletion
        if ($customer->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot delete your own account!');
        }

        $customer->delete();
        return redirect()->route('admin.customers.index')
            ->with('success', 'User deleted successfully!');
    }
}
