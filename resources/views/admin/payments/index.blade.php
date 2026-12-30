<x-app-layout>
    <div class="max-w-7xl mx-auto">
        <!-- Page Header -->
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Payments</h1>
                <p class="mt-2 text-sm text-gray-600">Manage student payments</p>
            </div>
            <div class="flex gap-2">
                <button @click="$refs.bulkModal.showModal()" class="btn-secondary">Generate Bulk Payments</button>
                <a href="{{ route('admin.payments.create') }}" class="btn-primary">Create Payment</a>
            </div>
        </div>

        <!-- Filters -->
        <div class="mb-6 card">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.payments.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <input type="text" name="search" placeholder="Search by student name..." value="{{ request('search') }}" class="input-field">
                    
                    <select name="status" class="input-field">
                        <option value="">All Status</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                    </select>
                    
                    <input type="month" name="billing_month" value="{{ request('billing_month') }}" class="input-field">
                    
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex-1">Filter</button>
                        @if(request()->hasAny(['search', 'status', 'billing_month']))
                            <a href="{{ route('admin.payments.index') }}" class="btn-secondary">Clear</a>
                        @endif
                    </div>
                </form>
            </div>
        </div>

        <!-- Payments Table -->
        <div class="card">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Billing Month</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Date</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($payments as $payment)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $payment->student->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $payment->student->email }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $payment->billing_month }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    Rs. {{ number_format($payment->amount, 2) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="badge {{ $payment->status === 'paid' ? 'badge-success' : 'badge-warning' }}">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $payment->payment_date ? $payment->payment_date->format('M d, Y') : 'N/A' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    @if($payment->status === 'pending')
                                        <button @click="markPaid({{ $payment->id }})" class="text-green-600 hover:text-green-900">
                                            Mark as Paid
                                        </button>
                                    @else
                                        <span class="text-gray-400">Paid</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                    No payments found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($payments->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Bulk Payment Modal -->
    <dialog x-ref="bulkModal" class="rounded-xl shadow-xl backdrop:bg-gray-900/50 p-0">
        <div class="w-96 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Generate Bulk Payments</h3>
            <form method="POST" action="{{ route('admin.payments.generate-bulk') }}">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="billing_month" class="label">Billing Month</label>
                        <input type="month" id="billing_month" name="billing_month" required class="input-field" value="{{ date('Y-m') }}">
                    </div>
                    <p class="text-sm text-gray-600">This will create payment records for all students with active room allocations.</p>
                    <div class="flex gap-2 pt-4">
                        <button type="submit" class="btn-primary flex-1">Generate</button>
                        <button type="button" @click="$refs.bulkModal.close()" class="btn-secondary flex-1">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </dialog>

    <!-- Mark Paid Modal -->
    <dialog x-ref="paidModal" class="rounded-xl shadow-xl backdrop:bg-gray-900/50 p-0">
        <div class="w-96 p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Mark Payment as Paid</h3>
            <form x-ref="paidForm" method="POST">
                @csrf
                <div class="space-y-4">
                    <div>
                        <label for="transaction_id" class="label">Transaction ID</label>
                        <input type="text" id="transaction_id" name="transaction_id" required class="input-field" placeholder="Enter transaction ID">
                    </div>
                    <div class="flex gap-2 pt-4">
                        <button type="submit" class="btn-primary flex-1">Confirm</button>
                        <button type="button" @click="$refs.paidModal.close()" class="btn-secondary flex-1">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </dialog>

    <script>
        function markPaid(paymentId) {
            const modal = document.querySelector('[x-ref="paidModal"]');
            const form = document.querySelector('[x-ref="paidForm"]');
            form.action = `/admin/payments/${paymentId}/mark-paid`;
            modal.showModal();
        }
    </script>
</x-app-layout>
