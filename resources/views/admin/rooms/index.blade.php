<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Rooms</h1>
                <p class="mt-2 text-sm text-gray-600">Manage hostel rooms</p>
            </div>
            <a href="{{ route('admin.rooms.create') }}" class="btn-primary">Add New Room</a>
        </div>

        <!-- Filters -->
        <div class="mb-6 card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.rooms.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" placeholder="Search by room number or block..." value="{{ request('search') }}" class="input-field">
                    
                    <select name="status" class="input-field">
                        <option value="">All Status</option>
                        <option value="available" {{ request('status') === 'available' ? 'selected' : '' }}>Available</option>
                        <option value="full" {{ request('status') === 'full' ? 'selected' : '' }}>Full</option>
                    </select>
                    
                    <select name="type" class="input-field">
                        <option value="">All Types</option>
                        <option value="AC" {{ request('type') === 'AC' ? 'selected' : '' }}>AC</option>
                        <option value="Non-AC" {{ request('type') === 'Non-AC' ? 'selected' : '' }}>Non-AC</option>
                    </select>
                    
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex-1">Filter</button>
                        @if(request()->hasAny(['search', 'status', 'type']))
                            <a href="{{ route('admin.rooms.index') }}" class="btn-secondary">Clear</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Rooms Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($rooms as $room)
                <div class="card hover:shadow-lg transition">
                    <div class="card-body">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-bold text-gray-900">Room {{ $room->room_number }}</h3>
                            <span class="badge {{ $room->status === 'available' ? 'badge-success' : 'badge-danger' }}">
                                {{ ucfirst($room->status) }}
                            </span>
                        </div>
                        
                        <div class="space-y-2 mb-4">
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                </svg>
                                Block {{ $room->block_name }}
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                                {{ $room->type }}
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                Occupancy: {{ $room->current_occupancy }} / {{ $room->capacity }}
                            </div>
                            <div class="flex items-center text-sm text-gray-600">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Rs. {{ number_format($room->price_per_month, 2) }}/month
                            </div>
                        </div>
                        
                        <div class="flex gap-2 mt-4 pt-4 border-t border-gray-200">
                            <a href="{{ route('admin.rooms.show', $room) }}" class="btn-secondary flex-1 text-center">View</a>
                            <a href="{{ route('admin.rooms.edit', $room) }}" class="btn-secondary flex-1 text-center">Edit</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-12 text-gray-500">
                    No rooms found.
                </div>
            @endforelse
        </div>

        @if($rooms->hasPages())
            <div class="mt-6">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
