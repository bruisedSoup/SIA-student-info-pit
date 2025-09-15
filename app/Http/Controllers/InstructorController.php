<?php

namespace App\Http\Controllers;

use App\Models\Instructor;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class InstructorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        $search = $request->input('search');
        
        $instructors = Instructor::when($search, function ($query, $search) {
            return $query->where('instructor_id', 'like', "%$search%")
                         ->orWhere('firstname', 'like', "%$search%")
                         ->orWhere('lastname', 'like', "%$search%")
                         ->orWhere('email', 'like', "%$search%")
                         ->orWhere('department', 'like', "%$search%");
        })->paginate(10); // 10 items per page

        return view('instructors.index', compact('instructors', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('instructors.create');
    }

    /**
     * Store a newly created resource in storage.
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
     * Display the specified resource.
     */
    /*public function show(Instructor $instructor)
    {
        //
    }*/

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Instructor $instructor)
    {
        return view ('instructors.edit', compact('instructor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Instructor $instructor)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:instructors,email,' . $instructor->id,
            'department' => 'required|string|max:100',
        ]);

        $instructor->update($validated);

        return redirect()->route('instructors.index')->with('success', 'Instructor updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Instructor $instructor)
    {
        $instructor->delete();
        return redirect()->route('instructors.index')->with('success','Instructor deleted successfully!');
    }

    public function exportPDF()
    {
        $instructors = Instructor::orderBy('lastname')->orderBy('firstname')->get();
        $pdf = Pdf::loadView('instructors.pdf', compact('instructors'));
        return $pdf->download('instructors-list.pdf');
    }
}
