<x-app-layout>
    <div class="max-w-4xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Complaint Details</h1>
            </div>
            <a href="{{ route('student.complaints.index') }}" class="btn-secondary">Back to Complaints</a>
        </div>

        <div class="space-y-6">
            <!-- Complaint Details -->
            <div class="card">
                <div class="card-header">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">{{ $complaint->title }}</h3>
                        <div class="flex gap-2">
                            <span class="badge {{ $complaint->priority === 'high' ? 'badge-danger' : ($complaint->priority === 'medium' ? 'badge-warning' : 'badge-info') }}">
                                {{ ucfirst($complaint->priority) }} Priority
                            </span>
                            <span class="badge {{ $complaint->status === 'open' ? 'badge-danger' : ($complaint->status === 'in-progress' ? 'badge-warning' : 'badge-success') }}">
                                {{ ucfirst($complaint->status) }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="prose max-w-none">
                        <p class="text-gray-700">{{ $complaint->description }}</p>
                    </div>
                    <div class="mt-6 pt-6 border-t border-gray-200 flex items-center justify-between">
                        <p class="text-sm text-gray-500">Submitted on {{ $complaint->created_at->format('M d, Y \a\t h:i A') }}</p>
                        @if($complaint->status === 'open')
                            <form method="POST" action="{{ route('student.complaints.destroy', $complaint) }}" onsubmit="return confirm('Are you sure you want to delete this complaint?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger">Delete Complaint</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Status Timeline -->
            <div class="card">
                <div class="card-header">
                    <h3 class="text-lg font-semibold text-gray-900">Status Updates</h3>
                </div>
                <div class="card-body">
                    <div class="flow-root">
                        <ul class="-mb-8">
                            <li>
                                <div class="relative pb-8">
                                    <div class="relative flex space-x-3">
                                        <div>
                                            <span class="h-8 w-8 rounded-full {{ $complaint->status === 'resolved' ? 'bg-green-500' : ($complaint->status === 'in-progress' ? 'bg-yellow-500' : 'bg-red-500') }} flex items-center justify-center ring-8 ring-white">
                                                @if($complaint->status === 'resolved')
                                                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                                    </svg>
                                                @elseif($complaint->status === 'in-progress')
                                                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"/>
                                                    </svg>
                                                @else
                                                    <svg class="h-5 w-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                                    </svg>
                                                @endif
                                            </span>
                                        </div>
                                        <div class="flex min-w-0 flex-1 justify-between space-x-4 pt-1.5">
                                            <div>
                                                <p class="text-sm font-medium text-gray-900">Current Status: {{ ucfirst($complaint->status) }}</p>
                                                <p class="text-sm text-gray-500">
                                                    @if($complaint->status === 'resolved')
                                                        Your complaint has been resolved
                                                    @elseif($complaint->status === 'in-progress')
                                                        Your complaint is being processed
                                                    @else
                                                        Your complaint has been received and is pending review
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
