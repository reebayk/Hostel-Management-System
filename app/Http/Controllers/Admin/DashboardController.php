<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Room;
use App\Models\Allocation;
use App\Models\Payment;
use App\Models\Complaint;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_students' => User::where('role', 'student')->count(),
            'total_rooms' => Room::count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'active_allocations' => Allocation::where('status', 'active')->count(),
            'pending_payments' => Payment::where('status', 'pending')->count(),
            'pending_complaints' => Complaint::where('status', 'open')->count(),
            'total_revenue' => Payment::where('status', 'paid')->sum('amount'),
        ];

        $recentAllocations = Allocation::with(['student', 'room'])
            ->latest()
            ->take(5)
            ->get();

        $recentComplaints = Complaint::with('student')
            ->where('status', '!=', 'resolved')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentAllocations', 'recentComplaints'));
    }
}
