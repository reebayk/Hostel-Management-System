<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        
        $user->load([
            'activeAllocation.room',
            'payments' => function($query) {
                $query->latest()->take(5);
            },
            'complaints' => function($query) {
                $query->latest()->take(5);
            }
        ]);

        $stats = [
            'total_payments' => $user->payments()->count(),
            'pending_payments' => $user->payments()->where('status', 'pending')->count(),
            'paid_amount' => $user->payments()->where('status', 'paid')->sum('amount'),
            'total_complaints' => $user->complaints()->count(),
            'pending_complaints' => $user->complaints()->where('status', '!=', 'resolved')->count(),
        ];

        return view('student.dashboard', compact('user', 'stats'));
    }
}
