<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
                <p class="mt-2 text-sm text-gray-600">Student Details</p>
            </div>
            <a href="{{ route('admin.students.index') }}" class="btn-secondary">Back to Students</a>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Student Info -->
            <div class="lg:col-span-1">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Personal Information</h3>
                    </div>
                    <div class="card-body space-y-4">
                        <div>
                            <label class="text-sm font-medium text-gray-500">Email</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->email }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Phone</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->phone ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">CNIC</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $user->cnic ?? 'N/A' }}</p>
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-500">Status</label>
                            <p class="mt-1">
                                @if($user->activeAllocation)
                                    <span class="badge badge-success">Allocated</span>
                                @else
                                    <span class="badge badge-warning">Not Allocated</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if($user->activeAllocation)
                    <div class="card mt-6">
                        <div class="card-header">
                            <h3 class="text-lg font-semibold text-gray-900">Current Allocation</h3>
                        </div>
                        <div class="card-body space-y-4">
                            <div>
                                <label class="text-sm font-medium text-gray-500">Room</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->activeAllocation->room->room_number }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Block</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->activeAllocation->room->block_name }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Join Date</label>
                                <p class="mt-1 text-sm text-gray-900">{{ $user->activeAllocation->join_date->format('M d, Y') }}</p>
                            </div>
                            <div>
                                <label class="text-sm font-medium text-gray-500">Monthly Rent</label>
                                <p class="mt-1 text-sm text-gray-900">Rs. {{ number_format($user->activeAllocation->room->price_per_month, 2) }}</p>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Allocations & Payments -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Payment History -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Payment History</h3>
                    </div>
                    <div class="card-body">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Month</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                        <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Payment Date</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200">
                                    @forelse($user->payments as $payment)
                                        <tr>
                                            <td class="px-4 py-2 text-sm text-gray-900">{{ $payment->billing_month }}</td>
                                            <td class="px-4 py-2 text-sm text-gray-900">Rs. {{ number_format($payment->amount, 2) }}</td>
                                            <td class="px-4 py-2">
                                                <span class="badge {{ $payment->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-2 text-sm text-gray-500">{{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : 'N/A' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="px-4 py-6 text-center text-gray-500">No payment records</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Complaints -->
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-lg font-semibold text-gray-900">Complaints</h3>
                    </div>
                    <div class="card-body space-y-4">
                        @forelse($user->complaints as $complaint)
                            <div class="border-b border-gray-200 pb-4 last:border-0 last:pb-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $complaint->title }}</h4>
                                        <p class="mt-1 text-sm text-gray-500">{{ $complaint->description }}</p>
                                        <p class="mt-1 text-xs text-gray-400">{{ $complaint->created_at->format('M d, Y') }}</p>
                                    </div>
                                    <span class="badge {{ $complaint->status === 'open' ? 'badge-danger' : ($complaint->status === 'in-progress' ? 'badge-warning' : 'badge-success') }}">
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-4">No complaints</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
