<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Students</h1>
                <p class="mt-2 text-sm text-gray-600">Manage all student records</p>
            </div>
        </div>

        <!-- Search -->
        <div class="mb-6 card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.students.index') }}" class="flex gap-4">
                    <input type="text" name="search" placeholder="Search by name, email, or CNIC..." value="{{ request('search') }}" class="input-field flex-1">
                    <button type="submit" class="btn-primary">Search</button>
                    @if(request('search'))
                        <a href="{{ route('admin.students.index') }}" class="btn-secondary">Clear</a>
                    @endif
                </form>
            </div>
        </div>

        <!-- Students Table -->
        <div class="card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Room</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($students as $student)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="h-10 w-10 rounded-full bg-secondary-600 flex items-center justify-center">
                                            <span class="text-sm font-medium text-white">{{ substr($student->name, 0, 2) }}</span>
                                        </div>
                                        <div class="ml-4">
                                            <div class="text-sm font-medium text-gray-900">{{ $student->name }}</div>
                                            <div class="text-sm text-gray-500">{{ $student->cnic ?? 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $student->email }}</div>
                                    <div class="text-sm text-gray-500">{{ $student->phone ?? 'N/A' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    @if($student->activeAllocation)
                                        <div>Room {{ $student->activeAllocation->room->room_number }}</div>
                                        <div class="text-gray-500">{{ $student->activeAllocation->room->block_name }}</div>
                                    @else
                                        <span class="text-gray-400">Not allocated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($student->activeAllocation)
                                        <span class="badge badge-success">Allocated</span>
                                    @else
                                        <span class="badge badge-warning">Not Allocated</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <a href="{{ route('admin.students.show', $student) }}" class="text-secondary-600 hover:text-secondary-900">View Details</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    No students found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($students->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $students->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
