<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Models\Allocation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with('student');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('billing_month')) {
            $query->where('billing_month', $request->billing_month);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $payments = $query->latest()->paginate(15);

        return view('admin.payments.index', compact('payments'));
    }

    public function create(): View
    {
        $students = User::where('role', 'student')
            ->whereHas('activeAllocation')
            ->get();

        return view('admin.payments.create', compact('students'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'billing_month' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        // Check if payment already exists for this student and month
        $existing = Payment::where('student_id', $validated['student_id'])
            ->where('billing_month', $validated['billing_month'])
            ->first();

        if ($existing) {
            return back()->with('error', 'Payment for this month already exists for this student.');
        }

        Payment::create($validated);

        return redirect()->route('admin.payments.index')
            ->with('success', 'Payment record created successfully.');
    }

    public function markPaid(Request $request, Payment $payment): RedirectResponse
    {
        $validated = $request->validate([
            'transaction_id' => ['required', 'string', 'max:255'],
        ]);

        $payment->markAsPaid($validated['transaction_id']);

        return back()->with('success', 'Payment marked as paid successfully.');
    }

    public function generateBulk(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'billing_month' => ['required', 'string', 'regex:/^\d{4}-\d{2}$/'],
        ]);

        $billingMonth = $validated['billing_month'];

        // Get all students with active allocations
        $activeAllocations = Allocation::where('status', 'active')
            ->with(['student', 'room'])
            ->get();

        $created = 0;
        $skipped = 0;

        foreach ($activeAllocations as $allocation) {
            // Check if payment already exists
            $exists = Payment::where('student_id', $allocation->student_id)
                ->where('billing_month', $billingMonth)
                ->exists();

            if (!$exists) {
                Payment::create([
                    'student_id' => $allocation->student_id,
                    'amount' => $allocation->room->price_per_month,
                    'billing_month' => $billingMonth,
                    'status' => 'pending',
                ]);
                $created++;
            } else {
                $skipped++;
            }
        }

        $message = "Generated {$created} payment records.";
        if ($skipped > 0) {
            $message .= " Skipped {$skipped} existing records.";
        }

        return back()->with('success', $message);
    }
}
