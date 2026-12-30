<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Allocation Details</h1>
            </div>
            <div class="flex gap-2">
                @if($allocation->status === 'active')
                    <a href="{{ route('admin.allocations.edit', $allocation) }}" class="btn-primary">Edit</a>
                @endif
                <a href="{{ route('admin.allocations.index') }}" class="btn-secondary">Back</a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Student Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-semibold text-gray-900">Student Information</h3>
                </div>
                <div class="card-body space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Name</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $allocation->student->name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Email</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $allocation->student->email }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Phone</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $allocation->student->phone ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">CNIC</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $allocation->student->cnic ?? 'N/A' }}</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.students.show', $allocation->student) }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                            View Full Profile →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Room Info -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-semibold text-gray-900">Room Information</h3>
                </div>
                <div class="card-body space-y-4">
                    <div>
                        <label class="text-sm font-medium text-gray-500">Room Number</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $allocation->room->room_number }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Block</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $allocation->room->block_name }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Type</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $allocation->room->type }}</p>
                    </div>
                    <div>
                        <label class="text-sm font-medium text-gray-500">Monthly Rent</label>
                        <p class="mt-1 text-sm text-gray-900">Rs. {{ number_format($allocation->room->price_per_month, 2) }}</p>
                    </div>
                    <div>
                        <a href="{{ route('admin.rooms.show', $allocation->room) }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                            View Room Details →
                        </a>
                    </div>
                </div>
            </div>

            <!-- Allocation Details -->
            <div class="lg:col-span-2 card">
                <div class="card-header">
                    <h3 class="text-lg font-semibold text-gray-900">Allocation Details</h3>
                </div>
                <div class="card-body">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Join Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $allocation->join_date->format('M d, Y') }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Leave Date</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $allocation->leave_date ? $allocation->leave_date->format('M d, Y') : 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <p class="mt-1">
                                <span class="badge {{ $allocation->status === 'active' ? 'badge-success' : 'badge-info' }}">
                                    {{ ucfirst($allocation->status) }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
