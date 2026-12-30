<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Allocation;
use App\Models\Room;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AllocationController extends Controller
{
    public function index(Request $request): View
    {
        $query = Allocation::with(['student', 'room']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('student', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $allocations = $query->latest()->paginate(15);

        return view('admin.allocations.index', compact('allocations'));
    }

    public function create(): View
    {
        $students = User::where('role', 'student')
            ->whereDoesntHave('activeAllocation')
            ->get();
        
        $rooms = Room::where('status', 'available')->get();

        return view('admin.allocations.create', compact('students', 'rooms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'student_id' => ['required', 'exists:users,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'join_date' => ['required', 'date'],
        ]);

        // Check if student already has an active allocation
        $existingAllocation = Allocation::where('student_id', $validated['student_id'])
            ->where('status', 'active')
            ->first();

        if ($existingAllocation) {
            return back()->with('error', 'Student already has an active room allocation.');
        }

        // Check if room is available
        $room = Room::find($validated['room_id']);
        if ($room->isFull()) {
            return back()->with('error', 'Selected room is already full.');
        }

        Allocation::create($validated);

        return redirect()->route('admin.allocations.index')
            ->with('success', 'Room allocated successfully.');
    }

    public function show(Allocation $allocation): View
    {
        $allocation->load(['student', 'room']);

        return view('admin.allocations.show', compact('allocation'));
    }

    public function edit(Allocation $allocation): View
    {
        if ($allocation->status !== 'active') {
            return redirect()->route('admin.allocations.index')
                ->with('error', 'Only active allocations can be edited.');
        }

        $rooms = Room::where('status', 'available')
            ->orWhere('id', $allocation->room_id)
            ->get();

        return view('admin.allocations.edit', compact('allocation', 'rooms'));
    }

    public function update(Request $request, Allocation $allocation): RedirectResponse
    {
        $validated = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'join_date' => ['required', 'date'],
        ]);

        // If room is being changed, check availability
        if ($validated['room_id'] != $allocation->room_id) {
            $newRoom = Room::find($validated['room_id']);
            if ($newRoom->isFull()) {
                return back()->with('error', 'Selected room is already full.');
            }
        }

        $allocation->update($validated);

        return redirect()->route('admin.allocations.index')
            ->with('success', 'Allocation updated successfully.');
    }

    public function complete(Allocation $allocation): RedirectResponse
    {
        if ($allocation->status !== 'active') {
            return back()->with('error', 'Only active allocations can be completed.');
        }

        $allocation->complete();

        return back()->with('success', 'Allocation marked as completed.');
    }

    public function destroy(Allocation $allocation): RedirectResponse
    {
        $allocation->delete();

        return redirect()->route('admin.allocations.index')
            ->with('success', 'Allocation deleted successfully.');
    }
}
