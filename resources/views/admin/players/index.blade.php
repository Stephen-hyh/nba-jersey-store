@extends('layouts.admin')

@section('title', 'Players Management')
@section('header', 'Players')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">NBA Players</h2>
            <p class="text-gray-600 mt-1">Manage NBA players ({{ $players->total() }} total)</p>
        </div>
        <a href="{{ route('admin.players.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Add New Player
        </a>
    </div>

    <!-- Search and Filters -->
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <form method="GET" action="{{ route('admin.players.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                <input type="text" name="search" value="{{ request('search') }}" 
                    class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                    placeholder="Name, Number, Team..."
                    autocomplete="off">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Team</label>
                <select name="team_id" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Teams</option>
                    @foreach($teams as $team)
                        <option value="{{ $team->id }}" {{ request('team_id') == $team->id ? 'selected' : '' }}>
                            {{ $team->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Position</label>
                <select name="position" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Positions</option>
                    <option value="Point Guard" {{ request('position') == 'Point Guard' ? 'selected' : '' }}>Point Guard</option>
                    <option value="Shooting Guard" {{ request('position') == 'Shooting Guard' ? 'selected' : '' }}>Shooting Guard</option>
                    <option value="Small Forward" {{ request('position') == 'Small Forward' ? 'selected' : '' }}>Small Forward</option>
                    <option value="Power Forward" {{ request('position') == 'Power Forward' ? 'selected' : '' }}>Power Forward</option>
                    <option value="Center" {{ request('position') == 'Center' ? 'selected' : '' }}>Center</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                <select name="status" class="w-full px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                    <option value="">All Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="md:col-span-4 flex justify-between items-center">
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                        Search
                    </button>
                    <a href="{{ route('admin.players.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                        Clear
                    </a>
                </div>
                
                <!-- Sort Options -->
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Sort by:</label>
                    <select name="sort_by" onchange="this.form.submit()" class="px-3 py-1 border rounded text-sm">
                        <option value="id" {{ request('sort_by', 'id') == 'id' ? 'selected' : '' }}>ID</option>
                        <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>Name</option>
                        <option value="jersey_number" {{ request('sort_by') == 'jersey_number' ? 'selected' : '' }}>Number</option>
                        <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>Date Created</option>
                    </select>
                    <select name="sort_order" onchange="this.form.submit()" class="px-3 py-1 border rounded text-sm">
                        <option value="asc" {{ request('sort_order', 'asc') == 'asc' ? 'selected' : '' }}>Ascending</option>
                        <option value="desc" {{ request('sort_order') == 'desc' ? 'selected' : '' }}>Descending</option>
                    </select>
                </div>
            </div>
        </form>
    </div>

    <!-- Players Table -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 table-auto">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Number</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Team</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Position</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase w-32">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($players as $player)
                    <tr>
                        <td class="px-6 py-4 whitespace-nowrap">{{ $player->id }}</td>
                        <td class="px-6 py-4">
                            <div class="font-medium">{{ $player->name }}</div>
                            <div class="text-sm text-gray-500">{{ $player->slug }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="font-bold text-lg">#{{ $player->jersey_number }}</span>
                        </td>
                        <td class="px-6 py-4">{{ $player->team->name }}</td>
                        <td class="px-6 py-4">{{ $player->position }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs rounded-full {{ $player->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $player->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.players.edit', $player) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="{{ route('admin.players.destroy', $player) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-6 py-8 text-center text-gray-500">
                            <div class="text-lg mb-2">No players found</div>
                            <a href="{{ route('admin.players.create') }}" class="text-blue-600 hover:text-blue-800">Create your first player</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6 flex justify-between items-center">
        <div class="text-sm text-gray-700">
            Showing {{ $players->firstItem() ?? 0 }} to {{ $players->lastItem() ?? 0 }} of {{ $players->total() }} results
        </div>
        
        @if($players->hasPages())
            <div>
                {{ $players->links() }}
            </div>
        @endif
    </div>
@endsection
