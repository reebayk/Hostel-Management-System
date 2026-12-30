<x-app-layout>
    <div class="max-w-2xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Create Payment</h1>
                <p class="mt-2 text-sm text-gray-600">Generate a new payment record</p>
            </div>
            <a href="{{ route('admin.payments.index') }}" class="btn-secondary">Back</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.payments.store') }}">
                    @csrf

                    <div class="space-y-6">
                        <!-- Student -->
                        <div>
                            <label for="student_id" class="label">Student</label>
                            <select id="student_id" name="student_id" required class="input-field">
                                <option value="">Select a student</option>
                                @foreach($students as $student)
                                    <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                        {{ $student->name }} ({{ $student->email }})
                                    </option>
                                @endforeach
                            </select>
                            @error('student_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Amount -->
                        <div>
                            <label for="amount" class="label">Amount (Rs.)</label>
                            <input id="amount" type="number" name="amount" value="{{ old('amount') }}" step="0.01" min="0.01" required class="input-field">
                            @error('amount')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Billing Month -->
                        <div>
                            <label for="billing_month" class="label">Billing Month</label>
                            <input id="billing_month" type="month" name="billing_month" value="{{ old('billing_month', date('Y-m')) }}" required class="input-field">
                            @error('billing_month')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex gap-4 pt-4">
                            <button type="submit" class="btn-primary">Create Payment</button>
                            <a href="{{ route('admin.payments.index') }}" class="btn-secondary">Cancel</a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
