<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Complaint Details</h1>
            </div>
            <a href="{{ route('admin.complaints.index') }}" class="btn-secondary">Back to Complaints</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Complaint Details -->
            <div class="lg:col-span-2 space-y-6">
                <div class="card">
                    <div class="card-header">
                        <div class="flex items-center justify-between">
                            <h3 class="text-lg font-semibold text-gray-900">{{ $complaint->title }}</h3>
                            <span class="badge {{ $complaint->priority === 'high' ? 'badge-danger' : ($complaint->priority === 'medium' ? 'badge-warning' : 'badge-info') }}">
                                {{ ucfirst($complaint->priority) }} Priority
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="prose max-w-none">
                            <p class="text-gray-700">{{ $complaint->description }}</p>
                        </div>
                        <div class="mt-6 pt-6 border-t border-gray-200">
                            <p class="text-sm text-gray-500">Submitted on {{ $complaint->created_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Student Info -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Student</h3>
                    </div>
                    <div class="card-body space-y-3">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Name</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $complaint->student->name }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $complaint->student->email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Phone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $complaint->student->phone ?? 'N/A' }}</p>
                        </div>
                        <a href="{{ route('admin.students.show', $complaint->student) }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                            View Profile →
                        </a>
                    </div>
                </div>

                <!-- Status Update -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Update Status</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.complaints.update-status', $complaint) }}">
                            @csrf
                            @method('PATCH')
                            <div class="space-y-4">
                                <div>
                                    <label class="text-sm font-medium text-gray-500 mb-2 block">Current Status</label>
                                    <span class="badge {{ $complaint->status === 'open' ? 'badge-danger' : ($complaint->status === 'in-progress' ? 'badge-warning' : 'badge-success') }}">
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </div>
                                <div>
                                    <label for="status" class="label">New Status</label>
                                    <select id="status" name="status" required class="input-field">
                                        <option value="open" {{ $complaint->status === 'open' ? 'selected' : '' }}>Open</option>
                                        <option value="in-progress" {{ $complaint->status === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                                        <option value="resolved" {{ $complaint->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                                    </select>
                                </div>
                                <button type="submit" class="btn-primary w-full">Update Status</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
