<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jersey;
use App\Models\JerseyImage;
use App\Models\Team;
use App\Models\Player;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class JerseyController extends Controller
{
    /**
     * Display a listing of jerseys.
     */
    public function index(Request $request)
    {
        $query = Jersey::with(['team', 'player', 'images']);

        // Search functionality with input validation
        if ($request->filled('search')) {
            $search = trim($request->search);
            
            // Basic security validation - reject obvious SQL injection attempts
            if (strlen($search) > 100 || 
                preg_match('/[\'";\\\\]|union|select|drop|delete|insert|update|exec|script/i', $search)) {
                return redirect()->route('admin.jerseys.index')
                    ->with('error', 'Invalid search query. Please use normal text only.');
            }
            
            // Clean and escape the search term
            $search = htmlspecialchars($search, ENT_QUOTES, 'UTF-8');
            
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('team', function($teamQuery) use ($search) {
                      $teamQuery->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('player', function($playerQuery) use ($search) {
                      $playerQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by team
        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            } elseif ($request->status === 'featured') {
                $query->where('is_featured', true);
            }
        }

        // Filter by stock status
        if ($request->filled('stock')) {
            if ($request->stock === 'in_stock') {
                $query->where('stock_quantity', '>', 0);
            } elseif ($request->stock === 'out_of_stock') {
                $query->where('stock_quantity', '<=', 0);
            } elseif ($request->stock === 'low_stock') {
                $query->where('stock_quantity', '>', 0)->where('stock_quantity', '<=', 10);
            }
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        
        $allowedSorts = ['created_at', 'name', 'price', 'stock_quantity', 'view_count'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->latest();
        }

        $jerseys = $query->paginate(10)->appends($request->query());

        // Get filter options
        $teams = Team::active()->get();

        return view('admin.jerseys.index', compact('jerseys', 'teams'));
    }

    /**
     * Show the form for creating a new jersey.
     */
    public function create()
    {
        $teams = Team::active()->get();
        $players = Player::active()->get();
        $categories = Category::active()->get();

        return view('admin.jerseys.create', compact('teams', 'players', 'categories'));
    }

    /**
     * Store a newly created jersey in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'team_id' => 'required|exists:teams,id',
            'player_id' => 'nullable|exists:players,id',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'edition' => 'required|string|max:100',
            'season' => 'required|string|max:20',
            'brand' => 'required|string|max:100',
            'sku' => 'required|string|max:100|unique:jerseys,sku',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'categories' => 'array',
            'categories.*' => 'exists:categories,id',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:10240', // 10MB max
        ]);

        // Generate unique slug
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        
        while (Jersey::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        $validated['slug'] = $slug;
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        // Create jersey
        $jersey = Jersey::create($validated);

        // Handle image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . $index . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/jerseys'), $imageName);
                
                $jersey->images()->create([
                    'image_path' => 'images/jerseys/' . $imageName,
                    'is_primary' => $index === 0, // First image is primary
                    'sort_order' => $index + 1,
                ]);
            }
        }

        // Attach categories
        if ($request->has('categories')) {
            $jersey->categories()->attach($request->categories);
        }

        return redirect()->route('admin.jerseys.index')
            ->with('success', 'Jersey created successfully!');
    }

    /**
     * Show the form for editing the specified jersey.
     */
    public function edit(Jersey $jersey)
    {
        $teams = Team::active()->get();
        $players = Player::active()->get();
        $categories = Category::active()->get();
        $jersey->load('categories');

        return view('admin.jerseys.edit', compact('jersey', 'teams', 'players', 'categories'));
    }

    /**
     * Update the specified jersey in storage.
     */
    public function update(Request $request, Jersey $jersey)
    {
        $validated = $request->validate([
            'team_id' => 'required|exists:teams,id',
            'player_id' => 'nullable|exists:players,id',
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'sale_price' => 'nullable|numeric|min:0|lt:price',
            'edition' => 'required|string',
            'season' => 'required|string',
            'brand' => 'required|string',
            'sku' => 'required|string|unique:jerseys,sku,' . $jersey->id,
            'stock_quantity' => 'required|integer|min:0',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'categories' => 'array',
            'images' => 'nullable|array|max:5',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:10240',
        ]);

        // Generate unique slug (excluding current jersey)
        $baseSlug = Str::slug($validated['name']);
        $slug = $baseSlug;
        $counter = 1;
        
        while (Jersey::where('slug', $slug)->where('id', '!=', $jersey->id)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }
        
        $validated['slug'] = $slug;
        $validated['is_featured'] = $request->has('is_featured');
        $validated['is_active'] = $request->has('is_active');

        $jersey->update($validated);

        // Handle new image uploads
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $imageName = time() . '_' . $index . '.' . $image->getClientOriginalExtension();
                $image->move(public_path('images/jerseys'), $imageName);
                
                $jersey->images()->create([
                    'image_path' => 'images/jerseys/' . $imageName,
                    'is_primary' => $jersey->images()->count() === 0 && $index === 0, // First image is primary if no existing images
                    'sort_order' => $jersey->images()->count() + $index + 1,
                ]);
            }
        }

        // Sync categories
        if ($request->has('categories')) {
            $jersey->categories()->sync($request->categories);
        } else {
            $jersey->categories()->detach();
        }

        return redirect()->route('admin.jerseys.index')
            ->with('success', 'Jersey updated successfully!');
    }

    /**
     * Remove the specified jersey from storage.
     */
    public function destroy(Jersey $jersey)
    {
        $jersey->delete();

        return redirect()->route('admin.jerseys.index')
            ->with('success', 'Jersey deleted successfully!');
    }

    /**
     * Delete a specific jersey image.
     */
    public function deleteImage(JerseyImage $image)
    {
        try {
            // Delete physical file
            $imagePath = public_path($image->image_path);
            if (file_exists($imagePath)) {
                unlink($imagePath);
            }

            // Delete from database
            $image->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()]);
        }
    }
}
