<?php

namespace App\Http\Controllers;

use App\Models\Jersey;
use App\Models\Review;
use App\Models\Order;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /**
     * Store a new review.
     */
    public function store(Request $request, Jersey $jersey)
    {
        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:100',
            'comment' => 'required|string|max:1000',
        ]);

        // Check if user has already reviewed this product
        $existingReview = Review::where('user_id', auth()->id())
                               ->where('jersey_id', $jersey->id)
                               ->first();

        if ($existingReview) {
            return redirect()->back()->with('error', 'You have already reviewed this product.');
        }

        // Check if this is a verified purchase
        $isVerifiedPurchase = Order::where('user_id', auth()->id())
                                   ->whereHas('items', function($query) use ($jersey) {
                                       $query->where('jersey_id', $jersey->id);
                                   })
                                   ->where('payment_status', 'paid')
                                   ->exists();

        // Create the review
        Review::create([
            'user_id' => auth()->id(),
            'jersey_id' => $jersey->id,
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'comment' => $validated['comment'],
            'is_verified_purchase' => $isVerifiedPurchase,
            'is_approved' => true, // Auto-approve for better UX
        ]);

        return redirect()->back()->with('success', 'Thank you for your review!');
    }

    /**
     * Update user's own review.
     */
    public function update(Request $request, Review $review)
    {
        // Ensure user owns this review
        if ($review->user_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'title' => 'nullable|string|max:100',
            'comment' => 'required|string|max:1000',
        ]);

        $review->update([
            'rating' => $validated['rating'],
            'title' => $validated['title'],
            'comment' => $validated['comment'],
            'is_approved' => true, // Keep approved
        ]);

        return redirect()->back()->with('success', 'Your review has been updated!');
    }

    /**
     * Delete user's own review.
     */
    public function destroy(Review $review)
    {
        // Ensure user owns this review
        if ($review->user_id !== auth()->id()) {
            abort(403);
        }

        $review->delete();

        return redirect()->back()->with('success', 'Your review has been deleted.');
    }
}
