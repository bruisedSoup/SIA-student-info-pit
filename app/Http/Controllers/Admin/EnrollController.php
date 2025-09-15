<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enroll;
use App\Models\Student;
use App\Models\Load;
use App\Models\User;
use App\Models\Subject;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class EnrollController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
{
    $search = $request->input('search', '');
    $subject = $request->input('subject', '');
    $instructor = $request->input('instructor', '');

    $query = Enroll::with(['student', 'teachingLoad.subject', 'teachingLoad.instructor'])
        ->when($search, function ($query, $search) {
            return $query->whereHas('student', function($q) use ($search) {
                $q->where('firstname', 'like', "%$search%")
                  ->orWhere('lastname', 'like', "%$search%")
                  ->orWhere('student_id', 'like', "%$search%")
                  ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%$search%"]);
            });
        })
        ->when($subject, function ($query, $subject) {
            return $query->whereHas('teachingLoad', function($q) use ($subject) {
                $q->whereHas('subject', function($q2) use ($subject) {
                    $q2->where('subject_code', 'like', "%$subject%");
                });
            });
        })
        ->when($instructor, function ($query, $instructor) {
            return $query->whereHas('teachingLoad.instructor', function($q) use ($instructor) {
                $q->where('firstname', 'like', "%$instructor%")
                  ->orWhere('lastname', 'like', "%$instructor%")
                  ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%$instructor%"]);
            });
        });

    // Rest of your sorting logic remains the same...
    $sortField = $request->get('sort', 'enrollment_date');
    $sortDirection = $request->get('direction', 'desc');

    switch ($sortField) {
        case 'student_id':
            $query->join('students', 'enrolls.student_id', '=', 'students.student_id')
                  ->orderBy('students.lastname', $sortDirection)
                  ->orderBy('students.firstname', $sortDirection)
                  ->select('enrolls.*');
            break;
        case 'load_id':
            $query->join('loads', 'enrolls.load_id', '=', 'loads.id')
                  ->join('subjects', 'loads.subject_id', '=', 'subjects.id')
                  ->orderBy('subjects.subject_code', $sortDirection)
                  ->select('enrolls.*');
            break;
        case 'enrollment_date':
            $query->orderBy('enrollment_date', $sortDirection);
            break;
        default:
            $query->orderBy('enrollment_date', 'desc');
    }

    $enrolls = $query->paginate(10);

    return view('admin.enroll.index', compact('enrolls', 'search', 'subject', 'instructor'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Get all students ordered by name for dropdown
        $students = Student::orderBy('firstname')
            ->orderBy('lastname')
            ->get();
            
        // Get available loads with their related instructor and subject
        $loads = Load::with(['instructor', 'subject'])
            ->whereHas('instructor') // Only loads with instructors
            ->whereHas('subject')    // Only loads with subjects
            ->orderBy('school_year', 'desc')
            ->orderBy('semester')
            ->get()
            ->filter(function($load) {
                // You can add logic here to check enrollment capacity if needed
                // For now, we'll show all loads
                return true;
            });
            
        // Get all users for dropdown
        $users = User::orderBy('name')->get();
        
        return view('admin.enroll.create', compact('students', 'loads', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|exists:students,student_id',
            'load_id' => 'required|exists:loads,id',
            'user_id' => 'required|exists:users,id',
            'enrollment_date' => 'required|date',
        ]);

        // Check if enrollment already exists
        $existingEnrollment = Enroll::where('student_id', $validated['student_id'])
            ->where('load_id', $validated['load_id'])
            ->first();

        if ($existingEnrollment) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Student is already enrolled in this load.']);
        }

        // Check if the load is still available (has capacity)
        $load = Load::with(['instructor', 'subject'])->find($validated['load_id']);
        if (!$load) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Selected load is not available.']);
        }

        Enroll::create($validated);

        return redirect()->route('admin.enroll.index')
            ->with('success', 'Enrollment added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Enroll $enroll)
    {
        $enroll->load(['student', 'teachingLoad.subject', 'teachingLoad.instructor', 'user']);
        return view('admin.enroll.show', compact('enroll'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Enroll $enroll)
    {
        // Get all students ordered by name for dropdown
        $students = Student::orderBy('firstname')
            ->orderBy('lastname')
            ->get();
            
        // Get all loads with their related instructor and subject for dropdown display
        $loads = Load::with(['instructor', 'subject'])
            ->whereHas('instructor')
            ->whereHas('subject')
            ->orderBy('school_year', 'desc')
            ->orderBy('semester')
            ->get();
            
        // Get all users for dropdown
        $users = User::orderBy('name')->get();
        
        return view('admin.enroll.edit', compact('enroll', 'students', 'loads', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Enroll $enroll)
    {
        $validated = $request->validate([
            'student_id' => 'required|string|exists:students,student_id',
            'load_id' => 'required|exists:loads,id',
            'user_id' => 'required|exists:users,id',
            'enrollment_date' => 'required|date',
        ]);

        // Check if enrollment already exists (excluding current record)
        $existingEnrollment = Enroll::where('student_id', $validated['student_id'])
            ->where('load_id', $validated['load_id'])
            ->where('enroll_id', '!=', $enroll->enroll_id)
            ->first();

        if ($existingEnrollment) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['error' => 'Student is already enrolled in this load.']);
        }

        $enroll->update($validated);

        return redirect()->route('admin.enroll.index')
            ->with('success', 'Enrollment updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Enroll $enroll)
    {
        try {
            $enroll->delete();
            return redirect()->route('admin.enroll.index')
                ->with('success', 'Enrollment deleted successfully!');
        } catch (\Exception $e) {
            return redirect()->route('admin.enroll.index')
                ->with('error', 'Error deleting enrollment: ' . $e->getMessage());
        }
    }

    /**
     * Export all enrollment data to PDF
     */
    public function exportPDF()
    {
        // Get ALL enrollment records with their relationships
        $enrolls = Enroll::with([
                'student', 
                'teachingLoad.subject', 
                'teachingLoad.instructor', 
                'user'
            ])
            ->orderBy('enrollment_date', 'desc')
            ->get();

        // Calculate summary statistics
        $totalEnrollments = $enrolls->count();
        $uniqueStudents = $enrolls->pluck('student_id')->unique()->count();
        $uniqueSubjects = $enrolls->pluck('teachingLoad.subject.subject_code')->unique()->count();
        $uniqueInstructors = $enrolls->pluck('teachingLoad.instructor.instructor_id')->unique()->count();

        $data = [
            'title' => 'Complete Enrollment Records',
            'date' => now()->format('F d, Y H:i:s'),
            'enrolls' => $enrolls,
            'adminName' => auth('admin')->user()->name ?? 'Administrator',
            'summary' => [
                'total_enrollments' => $totalEnrollments,
                'unique_students' => $uniqueStudents,
                'unique_subjects' => $uniqueSubjects,
                'unique_instructors' => $uniqueInstructors
            ]
        ];

        $pdf = PDF::loadView('admin.enroll.pdf', $data);
        $pdf->setPaper('A4', 'landscape'); // Set to landscape for better table display

        return $pdf->download('all_enrollments_' . now()->format('Y-m-d_H-i-s') . '.pdf');
    }

    /**
     * Generate filtered PDF report based on search criteria
     */
    public function generatePDF(Request $request)
{
    $query = Enroll::with([
            'student', 
            'teachingLoad.subject', 
            'teachingLoad.instructor', 
            'user'
        ]);

    $appliedFilters = [];

    // Apply search filter (student name or ID)
    if ($request->filled('search')) {
        $search = $request->search;
        $query->whereHas('student', function($q) use ($search) {
            $q->where('firstname', 'like', "%$search%")
              ->orWhere('lastname', 'like', "%$search%")
              ->orWhere('student_id', 'like', "%$search%")
              ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%$search%"]);
        });
        $appliedFilters['Student Search'] = $search;
    }

    // Apply subject filter
    if ($request->filled('subject')) {
        $subject = $request->subject;
        $query->whereHas('teachingLoad.subject', function($q) use ($subject) {
            $q->where('subject_code', 'like', "%$subject%");
        });
        $appliedFilters['Subject'] = $subject;
    }

    // Apply instructor filter
    if ($request->filled('instructor')) {
        $instructor = $request->instructor;
        $query->whereHas('teachingLoad.instructor', function($q) use ($instructor) {
            $q->where('firstname', 'like', "%$instructor%")
              ->orWhere('lastname', 'like', "%$instructor%")
              ->orWhereRaw("CONCAT(firstname, ' ', lastname) LIKE ?", ["%$instructor%"]);
        });
        $appliedFilters['Instructor'] = $instructor;
    }

    // Apply sorting (default to enrollment_date desc)
    $query->orderBy('enrollment_date', 'desc');

    $enrolls = $query->get();

    // Calculate statistics for filtered data
    $totalEnrollments = $enrolls->count();
    $uniqueStudents = $enrolls->pluck('student_id')->unique()->count();
    $uniqueSubjects = $enrolls->pluck('teachingLoad.subject.subject_code')->filter()->unique()->count();
    $uniqueInstructors = $enrolls->pluck('teachingLoad.instructor.instructor_id')->filter()->unique()->count();

    $data = [
        'title' => 'Filtered Enrollment Records Report',
        'date' => now()->format('F d, Y H:i:s'),
        'enrolls' => $enrolls,
        'adminName' => auth('admin')->user()->name ?? 'Administrator',
        'appliedFilters' => $appliedFilters,
        'summary' => [
            'total_enrollments' => $totalEnrollments,
            'unique_students' => $uniqueStudents,
            'unique_subjects' => $uniqueSubjects,
            'unique_instructors' => $uniqueInstructors
        ]
    ];

    $pdf = PDF::loadView('admin.enroll.pdf', $data);
    $pdf->setPaper('A4', 'landscape');

    $filename = 'filtered_enrollments_report_' . now()->format('Y-m-d_H-i-s') . '.pdf';
    
    return $pdf->download($filename);
}

    /**
     * Get available loads via AJAX (for dynamic loading)
     */
    public function getAvailableLoads(Request $request)
    {
        $query = Load::with(['instructor', 'subject'])
            ->whereHas('instructor')
            ->whereHas('subject');

        if ($request->filled('school_year')) {
            $query->where('school_year', $request->school_year);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        $loads = $query->orderBy('school_year', 'desc')
            ->orderBy('semester')
            ->get()
            ->map(function($load) {
                return [
                    'id' => $load->id,
                    'display_name' => $load->subject->subject_code . ' - ' . 
                        $load->subject->description . ' (' . 
                        $load->instructor->firstname . ' ' . $load->instructor->lastname . ') - ' .
                        $load->school_year . ' ' . $load->semester,
                    'subject_code' => $load->subject->subject_code,
                    'instructor_name' => $load->instructor->firstname . ' ' . $load->instructor->lastname,
                    'school_year' => $load->school_year,
                    'semester' => $load->semester
                ];
            });

        return response()->json($loads);
    }
}