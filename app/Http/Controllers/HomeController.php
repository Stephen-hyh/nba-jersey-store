<?php

namespace App\Http\Controllers;

use App\Models\Jersey;
use App\Models\Team;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        // Get best-selling jerseys based on order items
        $featuredJerseys = Jersey::with(['team', 'player', 'images'])
            ->withCount(['orderItems as total_sold' => function($query) {
                $query->selectRaw('COALESCE(SUM(quantity), 0)');
            }])
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->orderByDesc('total_sold')
            ->take(8)
            ->get();

        $categories = Category::active()->take(5)->get();
        
        $latestJerseys = Jersey::with(['team', 'player', 'images'])
            ->where('is_active', true)
            ->where('stock_quantity', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        $teams = Team::active()->get();

        return view('home', compact('featuredJerseys', 'categories', 'latestJerseys', 'teams'));
    }
}
