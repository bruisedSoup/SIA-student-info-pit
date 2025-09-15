<!DOCTYPE html>
<html>
<head>
    <title>{{ $title }}</title>
    <style>
        body { 
            font-family: sans-serif; 
            font-size: 10px; 
            margin: 0;
            padding: 20px;
        }
        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
        }
        th, td { 
            border: 1px solid black; 
            padding: 4px; 
            text-align: left; 
            vertical-align: top;
        }
        th {
            background-color: #f5f5f5;
            font-weight: bold;
        }
        .header { 
            text-align: center; 
            margin-bottom: 20px; 
        }
        .filter-info { 
            margin-bottom: 20px; 
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        .filter-info h3 {
            margin: 0 0 10px 0;
            color: #333;
        }
        .filter-item {
            margin: 5px 0;
        }
        .summary {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
        }
        .summary h3 {
            margin: 0 0 10px 0;
        }
        .summary-grid {
            display: table;
            width: 100%;
        }
        .summary-row {
            display: table-row;
        }
        .summary-cell {
            display: table-cell;
            padding: 5px;
            width: 25%;
        }
        .footer {
            margin-top: 30px;
            font-size: 10px;
        }
        .no-data {
            text-align: center;
            font-style: italic;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ $title }}</h2>
        <p>Generated on: {{ $date }}</p>
    </div>
    
    @if(!empty($appliedFilters))
    <div class="filter-info">
        <h3>Applied Filters:</h3>
        @foreach($appliedFilters as $filterName => $filterValue)
        <div class="filter-item">
            <strong>{{ $filterName }}:</strong> {{ $filterValue }}
        </div>
        @endforeach
    </div>
    @endif
    
    @if(isset($summary))
    <div class="summary">
        <h3>Report Summary</h3>
        <div class="summary-grid">
            <div class="summary-row">
                <div class="summary-cell"><strong>Total Enrollments:</strong> {{ $summary['total_enrollments'] }}</div>
                <div class="summary-cell"><strong>Unique Students:</strong> {{ $summary['unique_students'] }}</div>
                <div class="summary-cell"><strong>Unique Subjects:</strong> {{ $summary['unique_subjects'] }}</div>
                <div class="summary-cell"><strong>Unique Instructors:</strong> {{ $summary['unique_instructors'] }}</div>
            </div>
        </div>
    </div>
    @endif
    
    @if($enrolls->count() > 0)
    <table>
        <thead>
            <tr>
                <th style="width: 8%;">Enrollment ID</th>
                <th style="width: 8%;">Student ID</th>
                <th style="width: 15%;">Student Name</th>
                <th style="width: 12%;">Subject Code</th>
                <th style="width: 15%;">Instructor</th>
                <th style="width: 8%;">School Year</th>
                <th style="width: 7%;">Semester</th>
                <th style="width: 10%;">Enrollment Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrolls as $enroll)
            <tr>
                <td>{{ $enroll->enroll_id }}</td>
                <td>{{ $enroll->student_id }}</td>
                <td>
                    @if($enroll->student)
                        {{ $enroll->student->firstname }} {{ $enroll->student->lastname }}
                    @else
                        <span style="color: #666; font-style: italic;">Student not found</span>
                    @endif
                </td>
                <td>
                    @if($enroll->teachingLoad && $enroll->teachingLoad->subject)
                        {{ $enroll->teachingLoad->subject->subject_code }}
                    @else
                        <span style="color: #666; font-style: italic;">N/A</span>
                    @endif
                </td>
                <td>
                    @if($enroll->teachingLoad && $enroll->teachingLoad->instructor)
                        {{ $enroll->teachingLoad->instructor->firstname }} {{ $enroll->teachingLoad->instructor->lastname }}
                    @else
                        <span style="color: #666; font-style: italic;">Instructor not found</span>
                    @endif
                </td>
                <td>
                    @if($enroll->teachingLoad)
                        {{ $enroll->teachingLoad->school_year }}
                    @else
                        <span style="color: #666; font-style: italic;">N/A</span>
                    @endif
                </td>
                <td>
                    @if($enroll->teachingLoad)
                        {{ $enroll->teachingLoad->semester }}
                    @else
                        <span style="color: #666; font-style: italic;">N/A</span>
                    @endif
                </td>
                <td>{{ $enroll->enrollment_date->format('M d, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    <p><strong>Total Records:</strong> {{ $enrolls->count() }}</p>
    @else
    <div class="no-data">
        <p>No enrollment records found matching the specified criteria.</p>
    </div>
    @endif

    <div class="footer">
        <p><strong>Generated by:</strong> {{ $adminName }} (Admin)</p>
    </div>
</body>
</html>