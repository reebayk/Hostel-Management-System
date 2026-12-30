<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Allocation</h1>
                <p class="mt-2 text-sm text-gray-600">Update room allocation details</p>
            </div>
            <a href="{{ route('admin.allocations.index') }}" class="btn-secondary">Back</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.allocations.update', $allocation) }}">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <!-- Student (Read-only) -->
                        <div>
                            <label class="label">Student</label>
                            <div class="px-4 py-2 bg-gray-50 rounded-lg text-sm text-gray-900">
                                {{ $allocation->student->name }} ({{ $allocation->student->email }})
                            </div>
                        </div>

                        <!-- Room -->
                        <div>
                            <label for="room_id" class="label">Room</label>
                            <select id="room_id" name="room_id" required class="input-field">
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id', $allocation->room_id) == $room->id ? 'selected' : '' }}>
                                        Room {{ $room->room_number }} - {{ $room->block_name }} 
                                        ({{ $room->type }}, {{ $room->availableSlots() }} slots available)
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Join Date -->
                        <div>
                            <label for="join_date" class="label">Join Date</label>
                            <input id="join_date" type="date" name="join_date" value="{{ old('join_date', $allocation->join_date->format('Y-m-d')) }}" required class="input-field">
                            @error('join_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="btn-primary">Update Allocation</button>
                            <a href="{{ route('admin.allocations.index') }}" class="btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
