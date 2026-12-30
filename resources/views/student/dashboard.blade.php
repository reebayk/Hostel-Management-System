<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}!</h1>
            <p class="mt-2 text-sm text-gray-600">Here's an overview of your hostel information</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
            <x-stat-card
                title="Total Payments"
                :value="$stats['total_payments']"
                color="blue"
                :icon="'<svg class=\'w-6 h-6\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z\'/></svg>'"
            />

            <x-stat-card
                title="Pending Payments"
                :value="$stats['pending_payments']"
                color="yellow"
                :icon="'<svg class=\'w-6 h-6\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>'"
            />

            <x-stat-card
                title="Total Paid"
                :value="'Rs. ' . number_format($stats['paid_amount'], 0)"
                color="green"
                :icon="'<svg class=\'w-6 h-6\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z\'/></svg>'"
            />

            <x-stat-card
                title="My Complaints"
                :value="$stats['pending_complaints']"
                color="red"
                :icon="'<svg class=\'w-6 h-6\' fill=\'none\' stroke=\'currentColor\' viewBox=\'0 0 24 24\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z\'/></svg>'"
            />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Room Information -->
            <div class="lg:col-span-1">
                @if($user->activeAllocation)
                    <div class="card">
                        <div class="card-header">
                            <h3 class="text-lg font-semibold text-gray-900">My Room</h3>
                        </div>
                        <div class="card-body space-y-4">
                            <div class="text-center py-4">
                                <div class="text-4xl font-bold text-secondary-600 mb-2">
                                    {{ $user->activeAllocation->room->room_number }}
                                </div>
                                <p class="text-gray-600">{{ $user->activeAllocation->room->block_name }}</p>
                            </div>
                            <div class="border-t border-gray-200 pt-4 space-y-3">
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Room Type</span>
                                    <span class="font-medium text-gray-900">{{ $user->activeAllocation->room->type }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Monthly Rent</span>
                                    <span class="font-medium text-gray-900">Rs. {{ number_format($user->activeAllocation->room->price_per_month, 2) }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Join Date</span>
                                    <span class="font-medium text-gray-900">{{ $user->activeAllocation->join_date->format('M d, Y') }}</span>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-500">Occupancy</span>
                                    <span class="font-medium text-gray-900">{{ $user->activeAllocation->room->current_occupancy }} / {{ $user->activeAllocation->room->capacity }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card bg-yellow-50 border-yellow-200">
                        <div class="card-body text-center py-8">
                            <svg class="w-16 h-16 mx-auto text-yellow-500 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <h3 class="text-lg font-semibold text-yellow-900 mb-2">No Room Assigned</h3>
                            <p class="text-sm text-yellow-700">You don't have an active room allocation yet. Please contact the admin.</p>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Recent Activity -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Recent Payments -->
                <div class="card">
                    <div class="card-header flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Payments</h3>
                        <span class="text-sm text-gray-500">Last 5 transactions</span>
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
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $payment->billing_month }}</td>
                                            <td class="px-4 py-3 text-sm font-medium text-gray-900">Rs. {{ number_format($payment->amount, 2) }}</td>
                                            <td class="px-4 py-3">
                                                <span class="badge {{ $payment->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                                    {{ ucfirst($payment->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-500">{{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : 'N/A' }}</td>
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

                <!-- Recent Complaints -->
                <div class="card">
                    <div class="card-header flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-gray-900">My Complaints</h3>
                        <a href="{{ route('student.complaints.create') }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                            + New Complaint
                        </a>
                    </div>
                    <div class="card-body space-y-3">
                        @forelse($user->complaints as $complaint)
                            <div class="border-b border-gray-200 pb-3 last:border-0 last:pb-0">
                                <div class="flex items-start justify-between">
                                    <div class="flex-1">
                                        <h4 class="text-sm font-medium text-gray-900">{{ $complaint->title }}</h4>
                                        <p class="mt-1 text-sm text-gray-500">{{ Str::limit($complaint->description, 100) }}</p>
                                        <p class="mt-1 text-xs text-gray-400">{{ $complaint->created_at->diffForHumans() }}</p>
                                    </div>
                                    <span class="ml-4 badge {{ $complaint->status === 'open' ? 'badge-danger' : ($complaint->status === 'in-progress' ? 'badge-warning' : 'badge-success') }}">
                                        {{ ucfirst($complaint->status) }}
                                    </span>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-4">No complaints submitted</p>
                        @endforelse
                        
                        @if($user->complaints->count() > 0)
                            <div class="pt-3 border-t border-gray-200">
                                <a href="{{ route('student.complaints.index') }}" class="text-secondary-600 hover:text-secondary-900 text-sm">
                                    View All Complaints →
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
