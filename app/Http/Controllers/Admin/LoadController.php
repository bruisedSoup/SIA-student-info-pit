<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Load;
use App\Models\Instructor;
use App\Models\Subject;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LoadController extends Controller
{
    /**
     * Display a listing of teaching loads.
     */
    public function index(Request $request)
    {
        $instructorName = $request->input('instructor_name');
        $subjectName = $request->input('subject_name');
        
        $loads = Load::with(['instructor', 'subject'])
            ->when($instructorName, function ($query, $instructorName) {
                return $query->whereHas('instructor', function($q) use ($instructorName) {
                    $q->where('firstname', 'like', "%$instructorName%")
                      ->orWhere('lastname', 'like', "%$instructorName%")
                      ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%$instructorName%"]);
                });
            })
            ->when($subjectName, function ($query, $subjectName) {
                return $query->whereHas('subject', function($q) use ($subjectName) {
                    $q->where('subject_name', 'like', "%$subjectName%")
                      ->orWhere('subject_code', 'like', "%$subjectName%");
                });
            })
            ->orderBy('school_year', 'desc')
            ->orderBy('semester')
            ->paginate(10);

        return view('admin.loads.index', compact('loads', 'instructorName', 'subjectName'));
    }

    /**
     * Show the form for creating a new teaching load.
     */
    public function create()
{
    // Debug what's happening with instructors
    $instructors = Instructor::orderBy('lastname')
        ->orderBy('firstname')
        ->get();
    
    // Check if we got instructors back
    if ($instructors->isEmpty()) {
        // Log or handle the case where no instructors are found
        \Log::warning('No instructors found when trying to create a load');
    }
    
    // Group by department only after we know we have data
    $instructorsByDepartment = $instructors->groupBy('department');
    
    $subjects = Subject::orderBy('subject_code')->get();

    return view('admin.loads.create', [
        'instructors' => $instructorsByDepartment, 
        'subjects' => $subjects
    ]);
}
    /**
     * Store a newly created teaching load.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'instructor_id' => 'required|exists:instructors,instructor_id',
            'subject_code' => 'required|exists:subjects,subject_code',
            'semester' => 'required|string|in:1st Semester,2nd Semester,Summer',
            'school_year' => 'required|string|regex:/^\d{4}-\d{4}$/',
        ], [
            'school_year.regex' => 'The school year must be in the format YYYY-YYYY.',
        ]);

        // Check for duplicate load assignment
        $existingLoad = Load::where('instructor_id', $validated['instructor_id'])
            ->where('subject_code', $validated['subject_code'])
            ->where('semester', $validated['semester'])
            ->where('school_year', $validated['school_year'])
            ->first();

        if ($existingLoad) {
            return back()->withInput()
                ->with('error', 'This teaching load assignment already exists!');
        }

        Load::create($validated);

        return redirect()->route('admin.loads.index')
            ->with('success', 'Teaching load assigned successfully!');
    }


    /**
     * Show the form for editing a teaching load.
     */
    public function edit(Load $load)
{   
    // Make sure we have a single model instance, not a collection
    if ($load instanceof \Illuminate\Database\Eloquent\Collection) {
        // If it's a collection and has items, get the first one
        if ($load->count() > 0) {
            $load = $load->first();
        } else {
            // Handle the case where the collection is empty
            return redirect()->route('admin.loads.index')
                ->with('error', 'Load not found!');
        }
    }
    
    // Explicitly eager load the relationships
    $load = Load::with(['instructor', 'subject'])->find($load->id);
    
    // Check if the load exists
    if (!$load) {
        return redirect()->route('admin.loads.index')
            ->with('error', 'Load not found!');
    }
    
    $instructors = Instructor::orderBy('lastname')
        ->orderBy('firstname')
        ->get()
        ->groupBy('department');

    $subjects = Subject::orderBy('subject_code')->get();

    return view('admin.loads.edit', compact('load', 'instructors', 'subjects'));
}
    

    /**
     * Update the specified teaching load.
     */
    public function update(Request $request, Load $load)
    {
        $validated = $request->validate([
            'instructor_id' => 'required|exists:instructors,instructor_id',
            'subject_code' => 'required|exists:subjects,subject_code',
            'semester' => 'required|string|in:1st Semester,2nd Semester,Summer',
            'school_year' => 'required|string|regex:/^\d{4}-\d{4}$/',
        ], [
            'school_year.regex' => 'The school year must be in the format YYYY-YYYY.',
        ]);

        // Check for duplicate load assignment (excluding current record)
        $existingLoad = Load::where('id', '!=', $load->id)
            ->where('instructor_id', $validated['instructor_id'])
            ->where('subject_code', $validated['subject_code'])
            ->where('semester', $validated['semester'])
            ->where('school_year', $validated['school_year'])
            ->first();

        if ($existingLoad) {
            return back()->withInput()
                ->with('error', 'This teaching load assignment already exists!');
        }

        $load->update($validated);

        return redirect()->route('admin.loads.index')
            ->with('success', 'Teaching load updated successfully!');
    }

    /**
     * Remove the specified teaching load.
     */
    public function destroy(Load $load)
    {
        $load->delete();

        return redirect()->route('admin.loads.index')
            ->with('success', 'Teaching load removed successfully!');
    }

    /**
     * Export all teaching loads to PDF.
     */
    public function exportPDF(Request $request)
    {
        $loads = Load::with(['instructor', 'subject'])
            ->orderBy('school_year', 'desc')
            ->orderBy('semester')
            ->get();

        $filters = [
            'instructor_name' => $request->input('instructor_name', ''),
            'subject_name' => $request->input('subject_name', ''),
        ];

        $pdf = Pdf::loadView('admin.loads.pdf', compact('loads', 'filters'));
        return $pdf->download('teaching-loads-list.pdf');
    }

    /**
     * Generate filtered PDF report.
     */
    public function generatePDF(Request $request)
    {
        $query = Load::with(['instructor', 'subject']);

        if ($request->filled('instructor_name')) {
            $query->whereHas('instructor', function ($q) use ($request) {
                $q->where('firstname', 'like', '%' . $request->instructor_name . '%')
                  ->orWhere('lastname', 'like', '%' . $request->instructor_name . '%')
                  ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%{$request->instructor_name}%"]);
            });
        }

        if ($request->filled('subject_name')) {
            $query->whereHas('subject', function ($q) use ($request) {
                $q->where('subject_name', 'like', '%' . $request->subject_name . '%')
                  ->orWhere('subject_code', 'like', '%' . $request->subject_name . '%');
            });
        }

        $loads = $query->orderBy('school_year', 'desc')
            ->orderBy('semester')
            ->get();

        $filters = [
            'instructor_name' => $request->instructor_name ?? '',
            'subject_name' => $request->subject_name ?? '',
        ];

        $pdf = Pdf::loadView('admin.loads.pdf', compact('loads', 'filters'));
        return $pdf->stream('teaching-loads-report.pdf');
    }

    /**
     * Get instructors by department (AJAX).
     */
    public function getInstructorsByDepartment($department)
    {
        $instructors = Instructor::where('department', $department)
            ->orderBy('lastname')
            ->orderBy('firstname')
            ->get();

        return response()->json($instructors);
    }
}