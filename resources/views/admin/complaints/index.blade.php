<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Complaints</h1>
            <p class="mt-2 text-sm text-gray-600">Manage student complaints</p>
        </div>

        <!-- Filters -->
        <div class="mb-6 card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.complaints.index') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <select name="status" class="input-field">
                        <option value="">All Status</option>
                        <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Open</option>
                        <option value="in-progress" {{ request('status') === 'in-progress' ? 'selected' : '' }}>In Progress</option>
                        <option value="resolved" {{ request('status') === 'resolved' ? 'selected' : '' }}>Resolved</option>
                    </select>
                    
                    <select name="priority" class="input-field">
                        <option value="">All Priorities</option>
                        <option value="low" {{ request('priority') === 'low' ? 'selected' : '' }}>Low</option>
                        <option value="medium" {{ request('priority') === 'medium' ? 'selected' : '' }}>Medium</option>
                        <option value="high" {{ request('priority') === 'high' ? 'selected' : '' }}>High</option>
                    </select>
                    
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex-1">Filter</button>
                        @if(request()->hasAny(['status', 'priority']))
                            <a href="{{ route('admin.complaints.index') }}" class="btn-secondary">Clear</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Complaints List -->
        <div class="space-y-4">
            @forelse($complaints as $complaint)
                <div class="card hover:shadow-md transition">
                    <div class="card-body">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <div class="flex items-center gap-2 mb-2">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $complaint->title }}</h3>
                                    <span class="badge {{ $complaint->priority === 'high' ? 'badge-danger' : ($complaint->priority === 'medium' ? 'badge-warning' : 'badge-info') }}">
                                        {{ ucfirst($complaint->priority) }} Priority
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-3">{{ Str::limit($complaint->description, 200) }}</p>
                                <div class="flex items-center gap-4 text-sm text-gray-500">
                                    <span>By: {{ $complaint->student->name }}</span>
                                    <span>•</span>
                                    <span>{{ $complaint->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="ml-4 flex flex-col items-end gap-2">
                                <span class="badge {{ $complaint->status === 'open' ? 'badge-danger' : ($complaint->status === 'in-progress' ? 'badge-warning' : 'badge-success') }}">
                                    {{ ucfirst($complaint->status) }}
                                </span>
                                <a href="{{ route('admin.complaints.show', $complaint) }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                                    View Details →
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center py-12 text-gray-500">
                        No complaints found.
                    </div>
                </div>
            @endforelse
        </div>

        @if($complaints->hasPages())
            <div class="mt-6">
                {{ $complaints->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
