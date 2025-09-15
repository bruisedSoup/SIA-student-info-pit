<!DOCTYPE html>
<html>
<head>
    <title>Teaching Loads Report</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 4px; text-align: left; }
        .filter-info { margin-bottom: 10px; }
    </style>
</head>
<body>
    <h2>Teaching Loads Report</h2>
    <p>Generated on: {{ now()->format('Y-m-d H:i:s') }}</p>
    
    @if($filters['instructor_name'] || $filters['subject_name'])
    <div class="filter-info">
        <h3>Filters Applied:</h3>
        @if($filters['instructor_name'])
            <p>Instructor: {{ $filters['instructor_name'] }}</p>
        @endif
        @if($filters['subject_name'])
            <p>Subject: {{ $filters['subject_name'] }}</p>
        @endif
    </div>
    @endif
    
    <table>
        <thead>
            <tr>
                <th>Last Name</th>
                <th>First Name</th>
                <th>Department</th>
                <th>Subject Code</th>
                <th>Subject Name</th>
                <th>Units</th>
                <th>Semester</th>
                <th>School Year</th>
            </tr>
        </thead>
        <tbody>
            @foreach($loads as $load)
            <tr>
                <td>{{ $load->instructor->lastname }}</td>
                <td>{{ $load->instructor->firstname }}</td>
                <td>{{ $load->instructor->department }}</td>
                <td>{{ $load->subject->subject_code }}</td>
                <td>{{ $load->subject->subject_name }}</td>
                <td>{{ $load->subject->units }}</td>
                <td>{{ $load->semester }}</td>
                <td>{{ $load->school_year }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <p>Total Records: {{ $loads->count() }}</p>
</body>
</html>