<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Room {{ $room->room_number }}</h1>
                <p class="mt-2 text-sm text-gray-600">Update room information</p>
            </div>
            <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Back</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <!-- Room Number -->
                        <div>
                            <label for="room_number" class="label">Room Number</label>
                            <input id="room_number" type="text" name="room_number" value="{{ old('room_number', $room->room_number) }}" required class="input-field">
                            @error('room_number')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Block Name -->
                        <div>
                            <label for="block_name" class="label">Block Name</label>
                            <input id="block_name" type="text" name="block_name" value="{{ old('block_name', $room->block_name) }}" required class="input-field">
                            @error('block_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Type -->
                        <div>
                            <label for="type" class="label">Room Type</label>
                            <select id="type" name="type" required class="input-field">
                                <option value="Non-AC" {{ old('type', $room->type) === 'Non-AC' ? 'selected' : '' }}>Non-AC</option>
                                <option value="AC" {{ old('type', $room->type) === 'AC' ? 'selected' : '' }}>AC</option>
                            </select>
                            @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Capacity -->
                        <div>
                            <label for="capacity" class="label">Capacity</label>
                            <input id="capacity" type="number" name="capacity" value="{{ old('capacity', $room->capacity) }}" min="1" required class="input-field">
                            @error('capacity')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($room->current_occupancy > 0)
                                <p class="mt-1 text-sm text-yellow-600">Warning: This room currently has {{ $room->current_occupancy }} occupant(s)</p>
                            @endif
                        </div>

                        <!-- Price Per Month -->
                        <div>
                            <label for="price_per_month" class="label">Price Per Month (Rs.)</label>
                            <input id="price_per_month" type="number" name="price_per_month" value="{{ old('price_per_month', $room->price_per_month) }}" step="0.01" min="0.01" required class="input-field">
                            @error('price_per_month')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="btn-primary">Update Room</button>
                            <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($room->current_occupancy === 0)
            <div class="mt-6 card bg-red-50 border-red-200">
                <div class="card-body">
                    <h3 class="text-lg font-semibold text-red-900 mb-2">Danger Zone</h3>
                    <p class="text-sm text-red-700 mb-4">Deleting this room is permanent and cannot be undone.</p>
                    <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" onsubmit="return confirm('Are you sure you want to delete this room?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Delete Room</button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
