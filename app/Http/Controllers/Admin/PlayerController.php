<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Player;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlayerController extends Controller
{
    public function index(Request $request)
    {
        $query = Player::with('team');

        // Search
        if ($request->filled('search')) {
            $search = trim($request->search);
            if (strlen($search) <= 100 && 
                !preg_match('/[\'";\\\\]|union|select|drop|delete|insert|update|exec|script/i', $search)) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('jersey_number', 'like', "%{$search}%")
                      ->orWhereHas('team', function($teamQuery) use ($search) {
                          $teamQuery->where('name', 'like', "%{$search}%");
                      });
                });
            }
        }

        // Filter by team
        if ($request->filled('team_id')) {
            $query->where('team_id', $request->team_id);
        }

        // Filter by position
        if ($request->filled('position')) {
            $query->where('position', $request->position);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'id');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['id', 'name', 'jersey_number', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('id', 'asc');
        }

        $players = $query->paginate(15);
        $teams = Team::active()->orderBy('name')->get();

        return view('admin.players.index', compact('players', 'teams'));
    }

    public function create()
    {
        $teams = Team::active()->orderBy('name')->get();
        return view('admin.players.create', compact('teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'team_id' => 'required|exists:teams,id',
            'jersey_number' => 'required|integer|min:0|max:99',
            'position' => 'required|string|max:50',
            'bio' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        Player::create($validated);

        return redirect()->route('admin.players.index')
            ->with('success', 'Player created successfully!');
    }

    public function edit(Player $player)
    {
        $teams = Team::active()->orderBy('name')->get();
        return view('admin.players.edit', compact('player', 'teams'));
    }

    public function update(Request $request, Player $player)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'team_id' => 'required|exists:teams,id',
            'jersey_number' => 'required|integer|min:0|max:99',
            'position' => 'required|string|max:50',
            'bio' => 'nullable|string',
            'is_active' => 'boolean',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_active'] = $request->has('is_active');

        $player->update($validated);

        return redirect()->route('admin.players.index')
            ->with('success', 'Player updated successfully!');
    }

    public function destroy(Player $player)
    {
        $player->delete();

        return redirect()->route('admin.players.index')
            ->with('success', 'Player deleted successfully!');
    }
}
