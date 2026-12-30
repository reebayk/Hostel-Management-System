<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Room Allocations</h1>
                <p class="mt-2 text-sm text-gray-600">Manage student room assignments</p>
            </div>
            <a href="{{ route('admin.allocations.create') }}" class="btn-primary">Allocate Room</a>
        </div>

        <!-- Filters -->
        <div class="mb-6 card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.allocations.index') }}" class="flex gap-4">
                    <input type="text" name="search" placeholder="Search by student name..." value="{{ request('search') }}" class="input-field flex-1">
                    
                    <select name="status" class="input-field">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                    </select>
                    
                    <button type="submit" class="btn-primary">Filter</button>
                    @if(request()->hasAny(['search', 'status']))
                        <a href="{{ route('admin.allocations.index') }}" class="btn-secondary">Clear</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Allocations Table -->
        <div class="card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Room</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Join Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Leave Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($allocations as $allocation)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $allocation->student->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $allocation->student->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">Room {{ $allocation->room->room_number }}</div>
                                    <div class="text-sm text-gray-500">{{ $allocation->room->block_name }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $allocation->join_date->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $allocation->leave_date ? $allocation->leave_date->format('M d, Y') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="badge {{ $allocation->status === 'active' ? 'badge-success' : 'badge-info' }}">
                                        {{ ucfirst($allocation->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                    @if($allocation->status === 'active')
                                        <form method="POST" action="{{ route('admin.allocations.complete', $allocation) }}" class="inline" onsubmit="return confirm('Mark this allocation as completed?');">
                                            @csrf
                                            <button type="submit" class="text-yellow-600 hover:text-yellow-900">Complete</button>
                                        </form>
                                        <a href="{{ route('admin.allocations.edit', $allocation) }}" class="text-secondary-600 hover:text-secondary-900">Edit</a>
                                    @endif
                                    <a href="{{ route('admin.allocations.show', $allocation) }}" class="text-gray-600 hover:text-gray-900">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    No allocations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($allocations->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $allocations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
