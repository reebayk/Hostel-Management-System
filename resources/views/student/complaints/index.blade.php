<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">My Complaints</h1>
                <p class="mt-2 text-sm text-gray-600">View and manage your complaints</p>
            </div>
            <a href="{{ route('student.complaints.create') }}" class="btn-primary">Lodge New Complaint</a>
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
                                    <span>Submitted {{ $complaint->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="ml-4 flex flex-col items-end gap-2">
                                <span class="badge {{ $complaint->status === 'open' ? 'badge-danger' : ($complaint->status === 'in-progress' ? 'badge-warning' : 'badge-success') }}">
                                    {{ ucfirst($complaint->status) }}
                                </span>
                                <div class="flex gap-2">
                                    <a href="{{ route('student.complaints.show', $complaint) }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                                        View
                                    </a>
                                    @if($complaint->status === 'open')
                                        <span class="text-gray-300">•</span>
                                        <form method="POST" action="{{ route('student.complaints.destroy', $complaint) }}" class="inline" onsubmit="return confirm('Are you sure you want to delete this complaint?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center py-12">
                        <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">No Complaints Yet</h3>
                        <p class="text-gray-600 mb-4">You haven't submitted any complaints.</p>
                        <a href="{{ route('student.complaints.create') }}" class="btn-primary">
                            Lodge Your First Complaint
                        </a>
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
