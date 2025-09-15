<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SubjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        $subjects = Subject::when($search, function ($query, $search) {
                return $query->where('subject_code', 'like', "%{$search}%")
                            ->orWhere('subject_name', 'like', "%{$search}%")
                            ->orWhere('units', 'like', "%{$search}%");
            })
            ->orderBy('subject_code', 'asc')->paginate(10);

        return view('admin.subjects.index', compact('subjects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.subjects.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code',
            'subject_name' => 'required|string|max:255',
            'units' => 'required|integer|min:1|max:10',
        ]);

        Subject::create($validated);

        return redirect()->route('admin.subjects.index')->with('success','Subject added successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Subject $subject)
    {
        return view('admin.subjects.edit', compact('subject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Subject $subject)      
    {
        $validated = $request->validate([
            'subject_code' => 'required|unique:subjects,subject_code,' . $subject->id . ',id',
            'subject_name' => 'required',
            'units' => 'required|integer',
        ]);

        $subject->update($validated);

        return redirect()->route('admin.subjects.index')->with('success', 'Subject updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('admin.subjects.index')->with('success', 'Subject deleted successfully!');
    }

    public function exportPDF(Request $request)
    {
        $search = $request->input('search');
        
        // Create filters array to match the template
        $filters = [
            'search' => $search
        ];
        
        // Get subjects with optional search filter
        $subjects = Subject::when($search, function ($query, $search) {
                return $query->where('subject_code', 'like', "%{$search}%")
                            ->orWhere('subject_name', 'like', "%{$search}%")
                            ->orWhere('units', 'like', "%{$search}%");
            })
            ->orderBy('subject_code')
            ->get();
        
        $pdf = Pdf::loadView('admin.subjects.pdf', compact('subjects', 'filters'));
        return $pdf->download('subjects-report.pdf');
    }

    public function generatePDF(Request $request)
    {
        $search = $request->input('search');
        
        $subjects = Subject::when($search, function ($query, $search) {
            return $query->where('subject_code', 'like', "%{$search}%")
                        ->orWhere('subject_name', 'like', "%{$search}%")
                        ->orWhere('units', 'like', "%{$search}%");
        })->orderBy('subject_code', 'asc')->get();

        $filters = [
            'search' => $search
        ];

        $pdf = Pdf::loadView('admin.subjects.generate', compact('subjects', 'filters'));
        return $pdf->download('subjects-filtered-report.pdf');
    }
}   