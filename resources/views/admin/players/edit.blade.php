@extends('layouts.admin')

@section('title', 'Edit Player')
@section('header', 'Edit Player')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Edit Player</h2>
            <p class="text-gray-600 mt-1">Update player information</p>
        </div>
        <a href="{{ route('admin.players.index') }}" class="text-blue-600 hover:text-blue-800 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Back to Players
        </a>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.players.update', $player) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Name -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Player Name *</label>
                    <input type="text" name="name" value="{{ old('name', $player->name) }}" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="e.g., LeBron James">
                    @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Team -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Team *</label>
                    <select name="team_id" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Team</option>
                        @foreach($teams as $team)
                            <option value="{{ $team->id }}" {{ old('team_id', $player->team_id) == $team->id ? 'selected' : '' }}>
                                {{ $team->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('team_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Jersey Number -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jersey Number *</label>
                    <input type="number" name="jersey_number" value="{{ old('jersey_number', $player->jersey_number) }}" min="0" max="99" required
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="23">
                    @error('jersey_number')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Position -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Position *</label>
                    <select name="position" required class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">Select Position</option>
                        <option value="Point Guard" {{ old('position', $player->position) == 'Point Guard' ? 'selected' : '' }}>Point Guard (PG)</option>
                        <option value="Shooting Guard" {{ old('position', $player->position) == 'Shooting Guard' ? 'selected' : '' }}>Shooting Guard (SG)</option>
                        <option value="Small Forward" {{ old('position', $player->position) == 'Small Forward' ? 'selected' : '' }}>Small Forward (SF)</option>
                        <option value="Power Forward" {{ old('position', $player->position) == 'Power Forward' ? 'selected' : '' }}>Power Forward (PF)</option>
                        <option value="Center" {{ old('position', $player->position) == 'Center' ? 'selected' : '' }}>Center (C)</option>
                    </select>
                    @error('position')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Bio -->
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Biography</label>
                    <textarea name="bio" rows="4"
                        class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500"
                        placeholder="Brief biography about the player...">{{ old('bio', $player->bio) }}</textarea>
                    @error('bio')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Status -->
                <div class="md:col-span-2">
                    <label class="flex items-center">
                        <input type="checkbox" name="is_active" value="1" {{ old('is_active', $player->is_active) ? 'checked' : '' }}
                            class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500">
                        <span class="ml-2 text-sm font-medium text-gray-700">Active Player</span>
                    </label>
                </div>
            </div>

            <!-- Submit Buttons -->
            <div class="mt-8 flex justify-end space-x-3">
                <a href="{{ route('admin.players.index') }}" class="px-6 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    Update Player
                </button>
            </div>
        </form>
    </div>
@endsection
