<?php

namespace App\Http\Controllers;

use App\Models\Jersey;
use App\Models\Team;
use App\Models\Category;
use Illuminate\Http\Request;

class JerseyController extends Controller
{
    /**
     * Display a listing of jerseys.
     */
    public function index(Request $request)
    {
        $query = Jersey::with(['team', 'player', 'primaryImage'])
            ->active()
            ->inStock();

        // Filter by team
        if ($request->has('team') && $request->team) {
            $query->where('team_id', $request->team);
        }

        // Filter by category
        if ($request->has('category') && $request->category) {
            $query->whereHas('categories', function ($q) use ($request) {
                $q->where('categories.id', $request->category);
            });
        }

        // Filter by edition
        if ($request->has('edition') && $request->edition) {
            $query->where('edition', $request->edition);
        }

        // Filter by price range
        if ($request->has('min_price') && $request->min_price) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->has('max_price') && $request->max_price) {
            $query->where('price', '<=', $request->max_price);
        }

        // Search with input validation
        if ($request->filled('search')) {
            $search = trim($request->search);
            
            // Basic security validation - reject obvious SQL injection attempts
            if (strlen($search) > 100 || 
                preg_match('/[\'";\\\\]|union|select|drop|delete|insert|update|exec|script/i', $search)) {
                return redirect()->route('jerseys.index')
                    ->with('error', 'Invalid search query. Please use normal text only.');
            }
            
            // Clean and escape the search term
            $search = htmlspecialchars($search, ENT_QUOTES, 'UTF-8');
            
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhereHas('team', function($teamQuery) use ($search) {
                      $teamQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('player', function($playerQuery) use ($search) {
                      $playerQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('price', 'asc');
                break;
            case 'price_high':
                $query->orderBy('price', 'desc');
                break;
            case 'popular':
                $query->orderBy('view_count', 'desc');
                break;
            case 'latest':
            default:
                $query->latest();
                break;
        }

        $jerseys = $query->with(['images'])->paginate(12);
        $teams = Team::active()->get();
        $categories = Category::active()->get();

        return view('jerseys.index', compact('jerseys', 'teams', 'categories'));
    }

    /**
     * Display the specified jersey.
     */
    public function show(Jersey $jersey)
    {
        $jersey->load(['team', 'player', 'images', 'sizes', 'categories', 'reviews.user']);
        
        // Increment view count
        $jersey->incrementViewCount();

        // Get related jerseys (same team or same edition)
        $relatedJerseys = Jersey::with(['team', 'player', 'primaryImage'])
            ->active()
            ->inStock()
            ->where('id', '!=', $jersey->id)
            ->where(function ($query) use ($jersey) {
                $query->where('team_id', $jersey->team_id)
                      ->orWhere('edition', $jersey->edition);
            })
            ->take(4)
            ->get();

        return view('jerseys.show', compact('jersey', 'relatedJerseys'));
    }
}
