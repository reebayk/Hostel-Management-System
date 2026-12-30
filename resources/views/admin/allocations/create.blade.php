<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Allocate Room</h1>
                <p class="mt-2 text-sm text-gray-600">Assign a student to a room</p>
            </div>
            <a href="{{ route('admin.allocations.index') }}" class="btn-secondary">Back</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.allocations.store') }}">
                    @csrf

                    <div class="space-y-6">
                        <!-- Student -->
                        <div>
                            <label for="student_id" class="label">Student</label>
                            <select id="student_id" name="student_id" required class="input-field">
                                <option value="">Select a student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} ({{ $student->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($students->isEmpty())
                                <p class="mt-1 text-sm text-yellow-600">All students are currently allocated to rooms.</p>
                            @endif
                        </div>

                        <!-- Room -->
                        <div>
                            <label for="room_id" class="label">Room</label>
                            <select id="room_id" name="room_id" required class="input-field">
                                <option value="">Select a room</option>
                                @foreach($rooms as $room)
                                    <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                        Room {{ $room->room_number }} - {{ $room->block_name }} 
                                        ({{ $room->type }}, {{ $room->availableSlots() }} slots available, Rs. {{ number_format($room->price_per_month, 2) }}/month)
                                    </option>
                                @endforeach
                            </select>
                            @error('room_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            @if($rooms->isEmpty())
                                <p class="mt-1 text-sm text-yellow-600">No available rooms at the moment.</p>
                            @endif
                        </div>

                        <!-- Join Date -->
                        <div>
                            <label for="join_date" class="label">Join Date</label>
                            <input id="join_date" type="date" name="join_date" value="{{ old('join_date', date('Y-m-d')) }}" required class="input-field">
                            @error('join_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="btn-primary" {{ $students->isEmpty() || $rooms->isEmpty() ? 'disabled' : '' }}>
                                Allocate Room
                            </button>
                            <a href="{{ route('admin.allocations.index') }}" class="btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
