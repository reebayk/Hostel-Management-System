<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Complaint;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function index(Request $request): View
    {
        $complaints = $request->user()
            ->complaints()
            ->latest()
            ->paginate(15);

        return view('student.complaints.index', compact('complaints'));
    }

    public function create(): View
    {
        return view('student.complaints.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'priority' => ['required', 'in:low,medium,high'],
        ]);

        $request->user()->complaints()->create($validated);

        return redirect()->route('student.complaints.index')
            ->with('success', 'Complaint submitted successfully.');
    }

    public function show(Request $request, Complaint $complaint): View
    {
        // Ensure student can only view their own complaints
        if ($complaint->student_id !== $request->user()->id) {
            abort(403);
        }

        return view('student.complaints.show', compact('complaint'));
    }

    public function destroy(Request $request, Complaint $complaint): RedirectResponse
    {
        // Ensure student can only delete their own complaints
        if ($complaint->student_id !== $request->user()->id) {
            abort(403);
        }

        $complaint->delete();

        return redirect()->route('student.complaints.index')
            ->with('success', 'Complaint deleted successfully.');
    }
}
