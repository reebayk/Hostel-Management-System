<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Lodge New Complaint</h1>
                <p class="mt-2 text-sm text-gray-600">Submit a complaint or issue</p>
            </div>
            <a href="{{ route('student.complaints.index') }}" class="btn-secondary">Back</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('student.complaints.store') }}">
                    @csrf

                    <div class="space-y-6">
                        <!-- Title -->
                        <div>
                            <label for="title" class="label">Complaint Title</label>
                            <input id="title" type="text" name="title" value="{{ old('title') }}" required class="input-field" placeholder="Brief description of the issue">
                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="label">Detailed Description</label>
                            <textarea id="description" name="description" rows="6" required class="input-field" placeholder="Provide detailed information about your complaint...">{{ old('description') }}</textarea>
                            @error('description')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Priority -->
                        <div>
                            <label for="priority" class="label">Priority Level</label>
                            <select id="priority" name="priority" required class="input-field">
                                <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Low - Can wait</option>
                                <option value="medium" {{ old('priority', 'medium') === 'medium' ? 'selected' : '' }}>Medium - Needs attention</option>
                                <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>High - Urgent</option>
                            </select>
                            @error('priority')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-xs text-gray-500">Select the appropriate priority level for your complaint</p>
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="btn-primary">Submit Complaint</button>
                            <a href="{{ route('student.complaints.index') }}" class="btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Help Text -->
        <div class="mt-6 card bg-blue-50 border-blue-200">
            <div class="card-body">
                <h3 class="text-sm font-semibold text-blue-900 mb-2">Tips for Submitting Complaints</h3>
                <ul class="text-sm text-blue-800 space-y-1 list-disc list-inside">
                    <li>Be specific and provide as much detail as possible</li>
                    <li>Include relevant dates, times, and locations if applicable</li>
                    <li>Choose the appropriate priority level</li>
                    <li>You'll receive updates on your complaint status</li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
