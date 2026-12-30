<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Room {{ $room->room_number }}</h1>
                <p class="mt-2 text-sm text-gray-600">{{ $room->block_name }}</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('admin.rooms.edit', $room) }}" class="btn-primary">Edit Room</a>
                <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Back</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Room Details -->
            <div class="lg:col-span-1">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Room Details</h3>
                    </div>
                    <div class="card-body space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Room Number</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $room->room_number }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Block</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $room->block_name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Type</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $room->type }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Capacity</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $room->capacity }} person(s)</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Current Occupancy</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $room->current_occupancy }} / {{ $room->capacity }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <p class="mt-1">
                                <span class="badge {{ $room->status === 'available' ? 'badge-success' : 'badge-danger' }}">
                                    {{ ucfirst($room->status) }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Price Per Month</label>
                            <p class="mt-1 text-sm text-gray-900">Rs. {{ number_format($room->price_per_month, 2) }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Current Occupants -->
            <div class="lg:col-span-2">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Current Occupants</h3>
                    </div>
                    <div class="card-body">
                        @forelse($room->activeAllocations as $allocation)
                            <div class="flex items-center justify-between py-3 {{ !$loop->last ? 'border-b border-gray-200' : '' }}">
                                <div class="flex items-center">
                                    <div class="h-10 w-10 rounded-full bg-secondary-600 flex items-center justify-center">
                                        <span class="text-sm font-medium text-white">{{ substr($allocation->student->name, 0, 2) }}</span>
                                    </div>
                                    <div class="ml-4">
                                        <p class="text-sm font-medium text-gray-900">{{ $allocation->student->name }}</p>
                                        <p class="text-sm text-gray-500">{{ $allocation->student->email }}</p>
                                        <p class="text-xs text-gray-400">Joined: {{ $allocation->join_date->format('M d, Y') }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('admin.students.show', $allocation->student) }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                                    View Profile
                                </a>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-8">No current occupants</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
