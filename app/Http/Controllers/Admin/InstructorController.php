<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InstructorController extends Controller
{
    /**
     * Display a listing of instructors.
     */
    public function index(Request $request)
    {   
        $search = $request->input('search');
        $department = $request->input('department');
        
        $instructors = Instructor::query();
        
        // Apply search filter if provided
        if ($search) {
            $instructors->where(function($query) use ($search) {
                $query->where('instructor_id', 'like', "%$search%")
                    ->orWhere('firstname', 'like', "%$search%")
                    ->orWhere('lastname', 'like', "%$search%")
                    ->orWhere('email', 'like', "%$search%")
                    ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%$search%"]);
            });
        }
        
        // Apply department filter if provided
        if ($department) {
            $instructors->where('department', 'like', "%$department%");
        }
        
        // Apply ordering and pagination
        $instructors = $instructors->orderBy('lastname')
            ->orderBy('firstname')
            ->paginate(10);

        return view('admin.instructors.index', compact('instructors', 'search', 'department'));
    }

    /**
     * Show the form for creating a new instructor.
     */
    public function create()
    {
        $departments = Instructor::select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('admin.instructors.create', compact('departments'));
    }

    /**
     * Store a newly created instructor.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'instructor_id' => 'required|string|max:50|unique:instructors,instructor_id',
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|unique:instructors,email',
            'department' => 'required|string|max:100',
            'address' => 'nullable|string',
            'contact_number' => 'nullable|string',
            'gender' => 'required|string',
            'birthdate' => 'required|date',
        ]);

        // Create the instructor with all validated fields
        $instructor = new Instructor();
        $instructor->instructor_id = $validated['instructor_id'];
        $instructor->firstname = $validated['firstname'];
        $instructor->lastname = $validated['lastname'];
        $instructor->email = $validated['email'];
        $instructor->department = $validated['department'];
        $instructor->gender = $validated['gender'];
        $instructor->birthdate = $validated['birthdate'];
        
        // Optional fields
        if (isset($validated['address'])) {
            $instructor->address = $validated['address'];
        }
        
        if (isset($validated['contact_number'])) {
            $instructor->contact_number = $validated['contact_number'];
        }
        
        $instructor->save();

        return redirect()->route('admin.instructors.index')->with('success', 'Instructor added successfully!');
    }

    /**
     * Show the form for editing the specified instructor.
     */
    public function edit(Instructor $instructor)
    {
        $departments = Instructor::select('department')
            ->distinct()
            ->orderBy('department')
            ->pluck('department');

        return view('admin.instructors.edit', compact('instructor', 'departments'));
    }

    /**
     * Update the specified instructor.
     */
    public function update(Request $request, Instructor $instructor)
    {
        $validated = $request->validate([
            'instructor_id' => 'required|string|max:50|unique:instructors,instructor_id,'.$instructor->id,
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|unique:instructors,email,'.$instructor->id,
            'department' => 'required|string|max:100',
            'gender' => 'required|string|in:Male,Female,Other',
            'birthdate' => 'required|date',
            'address' => 'nullable|string',
            'contact_number' => 'nullable|string|max:20',
        ]);

        $instructor->update($validated);

        return redirect()->route('admin.instructors.index')
            ->with('success', 'Instructor updated successfully!');
    }

    /**
     * Remove the specified instructor.
     */
    public function destroy(Instructor $instructor)
    {
        // Check if instructor has teaching loads
        if ($instructor->loads()->exists()) {
            return redirect()->route('admin.instructors.index')
                ->with('error', 'Cannot delete instructor with assigned teaching loads!');
        }

        $instructor->delete();

        return redirect()->route('admin.instructors.index')
            ->with('success', 'Instructor deleted successfully!');
    }

    /**
     * Export instructors to PDF.
     */
    public function exportPDF()
    {
        $instructors = Instructor::orderBy('lastname')
            ->orderBy('firstname')
            ->get();

        $pdf = Pdf::loadView('admin.instructors.pdf', compact('instructors'));
        return $pdf->download('instructors-list.pdf');
    }

    public function generatePDF(Request $request)
{
    $filters = [
        'search' => $request->query('search'),
        'department' => $request->query('department')
    ];

    $query = Instructor::query();

    if ($filters['search']) {
        $query->where(function($q) use ($filters) {
            $q->where('instructor_id', 'like', "%{$filters['search']}%")
              ->orWhere('firstname', 'like', "%{$filters['search']}%")
              ->orWhere('lastname', 'like', "%{$filters['search']}%")
              ->orWhere('email', 'like', "%{$filters['search']}%");
        });
    }

    if ($filters['department']) {
        $query->where('department', 'like', "%{$filters['department']}%");
    }

    $instructors = $query->orderBy('lastname')
                        ->orderBy('firstname')
                        ->get();

    $pdf = PDF::loadView('admin.instructors.generate', [
        'instructors' => $instructors,
        'filters' => $filters
    ]);

    return $pdf->download('instructors-report-' . now()->format('Y-m-d') . '.pdf');
}
}