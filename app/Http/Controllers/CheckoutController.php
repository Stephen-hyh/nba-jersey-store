<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Jersey;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    /**
     * Display the checkout page.
     */
    public function index()
    {
        $cart = $this->getCart();
        
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        return view('checkout.index', compact('cart'));
    }

    /**
     * Buy now - add single item to cart and redirect to checkout.
     */
    public function buyNow(Request $request, Jersey $jersey)
    {
        try {
            \Log::info('Buy Now Request Started', [
                'jersey_id' => $jersey->id,
                'user_id' => auth()->id(),
                'request_data' => $request->all()
            ]);

            $validated = $request->validate([
                'size' => 'required|string|max:10',
                'quantity' => 'required|integer|min:1|max:10',
            ]);

            // Clear existing cart first
            $cart = $this->getOrCreateCart();
            $cart->items()->delete();

            // Add only the selected item
            $cartItem = $cart->items()->create([
                'jersey_id' => $jersey->id,
                'size' => $validated['size'],
                'quantity' => $validated['quantity'],
                'price' => $jersey->sale_price ?? $jersey->price,
            ]);

            \Log::info('Buy Now Cart Item Created', [
                'cart_id' => $cart->id,
                'cart_item_id' => $cartItem->id,
                'jersey_id' => $jersey->id,
                'size' => $validated['size'],
                'quantity' => $validated['quantity'],
                'price' => $jersey->sale_price ?? $jersey->price
            ]);

            // Redirect to checkout with success message
            return redirect()->route('checkout.index')->with('success', 'Item added to cart! Complete your purchase below.');
            
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Buy Now Validation Error', [
                'errors' => $e->errors(),
                'request_data' => $request->all()
            ]);
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            \Log::error('Buy Now Error: ' . $e->getMessage(), [
                'exception' => $e,
                'request_data' => $request->all(),
                'jersey_id' => $jersey->id ?? null
            ]);
            return redirect()->back()->with('error', 'Error processing buy now request: ' . $e->getMessage());
        }
    }

    /**
     * Process the checkout and create order.
     */
    public function store(Request $request)
    {
        $cart = $this->getCart();
        
        if (!$cart || $cart->items->count() === 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty!');
        }

        $validated = $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_email' => 'required|email|max:255',
            'shipping_phone' => 'required|string|max:20',
            'shipping_address' => 'required|string|max:500',
            'shipping_city' => 'required|string|max:100',
            'shipping_state' => 'required|string|max:100',
            'shipping_zip' => 'required|string|max:20',
            'payment_method' => 'required|in:credit_card,paypal,bank_transfer',
        ]);

        // Calculate totals
        $subtotal = $cart->total ?? 0; // Use total attribute from Cart model
        
        // Ensure we have a valid subtotal
        if ($subtotal <= 0) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty or has invalid items!');
        }
        
        $tax = $subtotal * 0.1; // 10% tax
        $shipping = 0; // Free shipping
        $total = $subtotal + $tax + $shipping;

        // Prepare shipping address
        $shippingAddress = $validated['shipping_address'] . ', ' . 
                          $validated['shipping_city'] . ', ' . 
                          $validated['shipping_state'] . ' ' . 
                          $validated['shipping_zip'];

        // Create order
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'ORD-' . strtoupper(Str::random(8)),
            'status' => 'processing', // Start with processing status
            'payment_status' => 'paid', // Simulate successful payment
            'payment_method' => $validated['payment_method'],
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'shipping_amount' => $shipping,
            'total_amount' => $total,
            'shipping_address' => $shippingAddress,
            'billing_address' => $shippingAddress, // Use same as shipping for now
            'shipping_name' => $validated['shipping_name'],
            'shipping_email' => $validated['shipping_email'],
            'shipping_phone' => $validated['shipping_phone'],
            'shipping_city' => $validated['shipping_city'],
            'shipping_state' => $validated['shipping_state'],
            'shipping_zip' => $validated['shipping_zip'],
        ]);

        // Create order items
        foreach ($cart->items as $cartItem) {
            OrderItem::create([
                'order_id' => $order->id,
                'jersey_id' => $cartItem->jersey_id,
                'jersey_name' => $cartItem->jersey->name, // Add jersey name snapshot
                'size' => $cartItem->size,
                'quantity' => $cartItem->quantity,
                'unit_price' => $cartItem->price, // Use correct field name
                'subtotal' => $cartItem->subtotal, // Use correct field name
            ]);
        }

        // Clear cart
        $cart->items()->delete();

        return redirect()->route('checkout.success', $order)->with('success', 'Order placed successfully!');
    }

    /**
     * Display order success page.
     */
    public function success(Order $order)
    {
        // Ensure user can only see their own orders
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        return view('checkout.success', compact('order'));
    }

    /**
     * Get current user's cart.
     */
    private function getCart()
    {
        if (auth()->check()) {
            $cart = Cart::where('user_id', auth()->id())->with(['items.jersey.images', 'items.jersey'])->first();
        } else {
            $sessionId = session()->getId();
            $cart = Cart::where('session_id', $sessionId)->with(['items.jersey.images', 'items.jersey'])->first();
        }
        
        // Ensure items and jerseys are loaded
        if ($cart) {
            $cart->load(['items', 'items.jersey']);
        }
        
        return $cart;
    }

    /**
     * Get or create cart for current user.
     */
    private function getOrCreateCart()
    {
        if (auth()->check()) {
            return Cart::firstOrCreate(['user_id' => auth()->id()]);
        }

        $sessionId = session()->getId();
        return Cart::firstOrCreate(['session_id' => $sessionId]);
    }
}
