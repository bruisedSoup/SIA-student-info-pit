<?php

namespace App\Http\Controllers;

use App\Models\Load;
use App\Models\Instructor;
use App\Models\Subject;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LoadController extends Controller
{
    public function index(Request $request)
    {
        $instructorName = $request->input('instructor_name');
        $subjectName = $request->input('subject_name');
        
        $loads = Load::with(['instructor', 'subject'])
            ->when($instructorName, function ($query, $instructorName) {
                return $query->whereHas('instructor', function($q) use ($instructorName) {
                    $q->where('firstname', 'like', "%$instructorName%")
                    ->orWhere('lastname', 'like', "%$instructorName%");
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
            ->paginate(5);

        return view('loads.index', compact('loads', 'instructorName', 'subjectName'));
    }

    public function create()
    {
        $departments = Instructor::select('department')->distinct()->orderBy('department')->get();
        $instructors = Instructor::orderBy('lastname')->orderBy('firstname')->get();
        $subjects = Subject::orderBy('subject_code')->get();

        return view('loads.create', compact('departments', 'instructors', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'instructor_id' => 'required|exists:instructors,instructor_id',
            'subject_code' => 'required|exists:subjects,subject_code',
            'semester' => 'required|string',
            'school_year' => 'required|string',
        ]);

        Load::create($request->all());

        return redirect()->route('loads.index')
                         ->with('success', 'Load assigned successfully!');
    }

    public function edit(Load $load)
    {
        $instructors = Instructor::orderBy('lastname')->orderBy('firstname')->get();
        $subjects = Subject::orderBy('subject_code')->get();
        
        return view('loads.edit', compact('load', 'instructors', 'subjects'));
    }

    public function update(Request $request, Load $load)
    {
        $validated = $request->validate([
            'instructor_id' => 'required|exists:instructors,instructor_id',
            'subject_code' => 'required|exists:subjects,subject_code',
            'semester' => 'required|string|max:50',
            'school_year' => 'required|string|max:50',
        ]);

        $load->update($validated);

        return redirect()->route('loads.index')->with('success', 'Load updated successfully!');
    }

    public function getInstructorsByDepartment($department)
    {
        $instructors = Instructor::where('department', $department)
            ->orderBy('lastname')
            ->orderBy('firstname')
            ->get();

        return response()->json($instructors);
    }

    // In your Load model
    public function instructor()
    {
        return $this->belongsTo(Instructor::class, 'instructor_id', 'instructor_id');
    }

    public function subject()
    {
        return $this->belongsTo(Subject::class, 'subject_code', 'subject_code');
    }

    public function destroy(Load $load)
    {
        $load->delete();
        return redirect()->route('loads.index')->with('success', 'Load removed successfully!');
    }

    public function exportPDF(Request $request)
    {
        $loads = Load::with(['instructor', 'subject'])
                    ->orderBy('school_year', 'desc')
                    ->orderBy('semester')
                    ->get();
                    
        // Get filters from the request
        $filters = [
            'instructor_name' => $request->input('instructor_name', ''),
            'subject_name' => $request->input('subject_name', ''),
        ];
        
        $pdf = Pdf::loadView('loads.pdf', compact('loads', 'filters'));
        return $pdf->download('teaching-loads.pdf');
    }

    public function generatePDF(Request $request)
    {
        $query = Load::with(['instructor', 'subject']);
        
        // Filter by instructor name if provided
        if ($request->filled('instructor_name')) {
            $query->whereHas('instructor', function ($q) use ($request) {
                $q->where('firstname', 'like', '%' . $request->instructor_name . '%')
                ->orWhere('lastname', 'like', '%' . $request->instructor_name . '%');
            });
        }
        
        // Filter by subject name if provided - FIXED TYPO HERE
        if ($request->filled('subject_name')) {
            $query->whereHas('subject', function ($q) use ($request) {
                $q->where('subject_name', 'like', '%' . $request->subject_name . '%')
                ->orWhere('subject_code', 'like', '%' . $request->subject_name . '%');
            });
        }
        
        // Apply sorting
        $loads = $query->orderBy('school_year', 'desc')
                    ->orderBy('semester')
                    ->get();
        
        // Store filters for display in the PDF
        $filters = [
            'instructor_name' => $request->instructor_name ?? '',
            'subject_name' => $request->subject_name ?? '',
        ];
        
        // Generate the PDF
        $pdf = Pdf::loadView('loads.pdf', compact('loads', 'filters'));
        
        return $pdf->stream('teaching_loads_report.pdf');
    }
}