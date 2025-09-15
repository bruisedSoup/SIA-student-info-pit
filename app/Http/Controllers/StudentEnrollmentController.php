<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enroll;
use App\Models\Load;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentEnrollmentController extends Controller
{
    public function index(Request $request)
    {
        // Get all distinct school years and semesters for the dropdowns
        $schoolYears = Enroll::where('user_id', Auth::id())
            ->join('loads', 'enrollment.load_id', '=', 'loads.id')
            ->select('loads.school_year')
            ->distinct()
            ->orderBy('loads.school_year', 'desc')
            ->pluck('loads.school_year');

        $semesters = Enroll::where('user_id', Auth::id())
            ->join('loads', 'enrollment.load_id', '=', 'loads.id')
            ->select('loads.semester')
            ->distinct()
            ->orderBy('loads.semester', 'desc')
            ->pluck('loads.semester');

        // Build the query with proper relationships
        $query = Enroll::with([
            'student',
            'teachingLoad.subject',
            'teachingLoad.instructor'
        ])
        ->where('user_id', Auth::id());

        // Apply filters if provided
        if ($request->has('school_year') && $request->school_year) {
            $query->whereHas('teachingLoad', function($q) use ($request) {
                $q->where('school_year', $request->school_year);
            });
        }

        if ($request->has('semester') && $request->semester) {
            $query->whereHas('teachingLoad', function($q) use ($request) {
                $q->where('semester', $request->semester);
            });
        }

        // Order the results by most recent first
        $query->orderBy('enrollment_date', 'desc');

        // Get the results
        $enrollments = $query->get();

        return view('studentEnrollment.index', compact('enrollments', 'schoolYears', 'semesters'));
    }

    public function exportPDF()
    {
        // Get all enrollments for the authenticated user
        $enrollments = Enroll::with([
            'student',
            'teachingLoad.subject',
            'teachingLoad.instructor'
        ])
        ->where('user_id', Auth::id())
        ->orderBy('enrollment_date', 'desc')
        ->get();
        
        // Get current user
        $user = Auth::user();
        
        // Generate PDF with all records
        $pdf = PDF::loadView('studentEnrollment.pdf', [
            'enrollments' => $enrollments,
            'user' => $user,
            'generated_at' => now()->format('F d, Y g:i A')
        ]);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'landscape');
        
        // Download PDF with a filename
        return $pdf->download('all-enrollment-records-'.now()->format('Y-m-d-His').'.pdf');
    }

    public function generatePDF(Request $request)
    {
        // Get filtered enrollments
        $enrollments = $this->getFilteredEnrollments($request);
        
        // Get current user
        $user = Auth::user();
        
        // Generate PDF
        $pdf = PDF::loadView('studentEnrollment.generate', [
            'enrollments' => $enrollments,
            'user' => $user,
            'school_year' => $request->school_year ?? 'All',
            'semester' => $request->semester ?? 'All'
        ]);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'landscape');
        
        // Download PDF with a filename
        return $pdf->download('enrollment-records-'.now()->format('Y-m-d').'.pdf');
    }

    private function getFilteredEnrollments(Request $request)
    {
        // Build the query with proper relationships - include student names for PDF
        $query = Enroll::with([
            'student', // Load all student fields for PDF generation
            'teachingLoad.subject',
            'teachingLoad.instructor'
        ])
        ->where('user_id', Auth::id());

        // Apply filters if provided
        if ($request->has('school_year') && $request->school_year) {
            $query->whereHas('teachingLoad', function($q) use ($request) {
                $q->where('school_year', $request->school_year);
            });
        }

        if ($request->has('semester') && $request->semester) {
            $query->whereHas('teachingLoad', function($q) use ($request) {
                $q->where('semester', $request->semester);
            });
        }

        // Order the results by most recent first
        $query->orderBy('enrollment_date', 'desc');

        return $query->get();
    }

    // Optional: Add a method to search by student name
    public function searchByStudentName(Request $request)
    {
        $searchTerm = $request->get('search');
        
        $query = Enroll::with([
            'student',
            'teachingLoad.subject',
            'teachingLoad.instructor'
        ])
        ->where('user_id', Auth::id());

        if ($searchTerm) {
            $query->whereHas('student', function($q) use ($searchTerm) {
                $q->where('firstname', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('lastname', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('student_number', 'LIKE', "%{$searchTerm}%");
            });
        }

        $enrollments = $query->orderBy('enrollment_date', 'desc')->get();

        return response()->json($enrollments);
    }

    public function schedule()
    {
        // Get the most recent school year available for the user through enrollments
        $latestYear = Enroll::where('user_id', Auth::id())
            ->join('loads', 'enrollment.load_id', '=', 'loads.id')
            ->select('loads.school_year')
            ->orderBy('loads.school_year', 'desc')
            ->first();

        if (!$latestYear) {
            return view('studentEnrollment.schedule', [
                'enrollments' => collect()
            ]);
        }

        // Get the most recent semester for the latest year
        $latestSemester = Enroll::where('user_id', Auth::id())
            ->join('loads', 'enrollment.load_id', '=', 'loads.id')
            ->where('loads.school_year', $latestYear->school_year)
            ->select('loads.semester')
            ->orderBy('loads.semester', 'desc')
            ->first();

        if (!$latestSemester) {
            return view('studentEnrollment.schedule', [
                'enrollments' => collect()
            ]);
        }

        // Get all enrollments for the latest semester of the latest year only
        $enrollments = Enroll::with([
            'student',
            'teachingLoad.subject',
            'teachingLoad.instructor'
        ])
        ->where('user_id', Auth::id())
        ->whereHas('teachingLoad', function($q) use ($latestYear, $latestSemester) {
            $q->where('school_year', $latestYear->school_year)
            ->where('semester', $latestSemester->semester);
        })
        ->orderBy('enrollment_date', 'desc')
        ->get();

        return view('studentEnrollment.schedule', compact('enrollments'));
    }

    public function printSchedule()
    {
        // Get the most recent school year available for the user through enrollments
        $latestYear = Enroll::where('user_id', Auth::id())
            ->join('loads', 'enrollment.load_id', '=', 'loads.id')
            ->select('loads.school_year')
            ->orderBy('loads.school_year', 'desc')
            ->first();

        if (!$latestYear) {
            return back()->with('error', 'No enrollment records found.');
        }

        // Get the most recent semester for the latest year
        $latestSemester = Enroll::where('user_id', Auth::id())
            ->join('loads', 'enrollment.load_id', '=', 'loads.id')
            ->where('loads.school_year', $latestYear->school_year)
            ->select('loads.semester')
            ->orderBy('loads.semester', 'desc')
            ->first();

        if (!$latestSemester) {
            return back()->with('error', 'No enrollment records found for the latest school year.');
        }

        // Get all enrollments for the latest semester of the latest year only
        $enrollments = Enroll::with([
            'student',
            'teachingLoad.subject',
            'teachingLoad.instructor'
        ])
        ->where('user_id', Auth::id())
        ->whereHas('teachingLoad', function($q) use ($latestYear, $latestSemester) {
            $q->where('school_year', $latestYear->school_year)
            ->where('semester', $latestSemester->semester);
        })
        ->orderBy('enrollment_date', 'desc')
        ->get();

        // Get current user
        $user = Auth::user();

        // Generate PDF
        $pdf = PDF::loadView('studentEnrollment.printSchedule', [
            'enrollments' => $enrollments,
            'user' => $user,
            'school_year' => $latestYear->school_year,
            'semester' => $latestSemester->semester,
            'generated_at' => now()->format('F d, Y g:i A')
        ]);

        // Set paper size and orientation
        $pdf->setPaper('A4', 'portrait');
        
        // Download PDF with a filename
        return $pdf->download('class-schedule-'.$latestYear->school_year.'-'.$latestSemester->semester.'-'.now()->format('Y-m-d').'.pdf');
    }
}