<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'student')
            ->with(['activeAllocation.room', 'payments']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('cnic', 'like', "%{$search}%");
            });
        }

        $students = $query->paginate(15);

        return view('admin.students.index', compact('students'));
    }

    public function show(User $user): View
    {
        if ($user->role !== 'student') {
            abort(404);
        }

        $user->load([
            'allocations.room',
            'payments' => function($query) {
                $query->latest();
            },
            'complaints' => function($query) {
                $query->latest();
            }
        ]);

        return view('admin.students.show', compact('user'));
    }
}
