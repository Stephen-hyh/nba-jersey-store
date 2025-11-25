<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Jersey;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the shopping cart.
     */
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cart->load('items.jersey.primaryImage');

        return view('cart.index', compact('cart'));
    }

    /**
     * Add item to cart.
     */
    public function add(Request $request, Jersey $jersey)
    {
        try {
            $request->validate([
                'size' => 'required|string|max:20',
                'quantity' => 'required|integer|min:1|max:10',
            ]);

            $cart = $this->getOrCreateCart();

            // Check if item already exists in cart
            $cartItem = $cart->items()
                ->where('jersey_id', $jersey->id)
                ->where('size', $request->size)
                ->first();

            if ($cartItem) {
                // Update quantity
                $cartItem->quantity += $request->quantity;
                $cartItem->save();
            } else {
                // Create new cart item
                $cart->items()->create([
                    'jersey_id' => $jersey->id,
                    'size' => $request->size,
                    'quantity' => $request->quantity,
                    'price' => $jersey->sale_price ?? $jersey->price,
                ]);
            }

            return redirect()->back()->with('success', 'Item added to cart successfully!');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Add to Cart Error: ' . $e->getMessage(), [
                'jersey_id' => $jersey->id,
                'request_data' => $request->all(),
                'exception' => $e
            ]);
            return redirect()->back()->with('error', 'Error adding item to cart: ' . $e->getMessage());
        }
    }

    /**
     * Update cart item quantity.
     */
    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem->update([
            'quantity' => $request->quantity,
        ]);

        return redirect()->back()->with('success', 'Cart updated successfully!');
    }

    /**
     * Remove item from cart.
     */
    public function remove(CartItem $cartItem)
    {
        $cartItem->delete();

        return redirect()->back()->with('success', 'Item removed from cart!');
    }

    /**
     * Clear all items from cart.
     */
    public function clear()
    {
        $cart = $this->getOrCreateCart();
        $cart->items()->delete();

        return redirect()->back()->with('success', 'Cart cleared successfully!');
    }

    /**
     * Get or create cart for current user.
     */
    private function getOrCreateCart()
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        // For guest users, use session
        $sessionId = session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }
}
