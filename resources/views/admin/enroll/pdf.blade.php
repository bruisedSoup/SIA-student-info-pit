<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }

        .header h1 {
            font-size: 24px;
            margin: 0 0 10px 0;
            color: #2c3e50;
        }

        .header h2 {
            font-size: 18px;
            margin: 0 0 15px 0;
            color: #34495e;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }

        .info-left, .info-right {
            flex: 1;
        }

        .info-left {
            margin-right: 20px;
        }

        .info-item {
            margin-bottom: 5px;
        }

        .info-label {
            font-weight: bold;
            color: #2c3e50;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        tr:hover {
            background-color: #e8f4f8;
        }

        .student-info {
            font-weight: bold;
            color: #2c3e50;
        }

        .subject-code {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #e74c3c;
        }

        .instructor-name {
            color: #27ae60;
        }

        .enrollment-date {
            color: #8e44ad;
            font-size: 11px;
        }

        .footer {
            margin-top: 30px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 15px;
            font-size: 10px;
            color: #7f8c8d;
        }

        .summary {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }

        .summary h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }

        .summary-grid {
            display: flex;
            justify-content: space-around;
            margin-top: 15px;
        }

        .summary-item {
            text-align: center;
            padding: 10px;
        }

        .summary-value {
            font-size: 16px;
            font-weight: bold;
            color: #3498db;
        }

        .no-records {
            text-align: center;
            padding: 50px;
            color: #7f8c8d;
            font-style: italic;
        }

        .filters {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .filters h3 {
            margin: 0 0 10px 0;
            color: #2c3e50;
        }

        .filters-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
        }

        .filters-list li {
            background-color: #e8f4f8;
            padding: 5px 10px;
            border-radius: 3px;
        }

        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
            
            .table-container {
                overflow-x: visible;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>ENROLLMENT RECORDS</h1>
        <h2>{{ $title }}</h2>
        <p class="enrollment-date">Generated on: {{ $date }}</p>
    </div>
    
    @if(isset($filters) && count($filters) > 0)
    <div class="filters">
        <h3>Applied Filters</h3>
        <ul class="filters-list">
            @if($filters['search'])
            <li><strong>Student Search:</strong> {{ $filters['search'] }}</li>
            @endif
            @if($filters['subject'])
            <li><strong>Subject:</strong> {{ $filters['subject'] }}</li>
            @endif
            @if($filters['instructor'])
            <li><strong>Instructor:</strong> {{ $filters['instructor'] }}</li>
            @endif
        </ul>
    </div>
    @endif
    
    @if(isset($summary))
    <div class="summary">
        <h3>Summary Statistics</h3>
        <div class="summary-grid">
            <div class="summary-item">
                <div class="summary-value">{{ $summary['total_enrollments'] }}</div>
                <div>Total Enrollments</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $summary['unique_students'] }}</div>
                <div>Students</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $summary['unique_subjects'] }}</div>
                <div>Subjects</div>
            </div>
            <div class="summary-item">
                <div class="summary-value">{{ $summary['unique_instructors'] }}</div>
                <div>Instructors</div>
            </div>
        </div>
    </div>
    @endif
    
    @if($enrolls->count() > 0)
    <div class="table-container">
        <table>
            <thead>
                <tr>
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
                    <td class="student-info">{{ $enroll->student_id }}</td>
                    <td class="student-info">
                        @if($enroll->student)
                            {{ $enroll->student->firstname }} {{ $enroll->student->lastname }}
                        @else
                            <span style="color: #666; font-style: italic;">Student not found</span>
                        @endif
                    </td>
                    <td class="subject-code">
                        @if($enroll->teachingLoad && $enroll->teachingLoad->subject)
                            {{ $enroll->teachingLoad->subject->subject_code }}
                        @else
                            <span style="color: #666; font-style: italic;">N/A</span>
                        @endif
                    </td>
                    <td class="instructor-name">
                        @if($enroll->teachingLoad && $enroll->teachingLoad->instructor)
                            {{ $enroll->teachingLoad->instructor->firstname }} {{ $enroll->teachingLoad->instructor->lastname }}
                        @else
                            <span style="color: #666; font-style: italic;">Instructor not found</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if($enroll->teachingLoad)
                            {{ $enroll->teachingLoad->school_year }}
                        @else
                            <span style="color: #666; font-style: italic;">N/A</span>
                        @endif
                    </td>
                    <td style="text-align: center;">
                        @if($enroll->teachingLoad)
                            {{ $enroll->teachingLoad->semester }}
                        @else
                            <span style="color: #666; font-style: italic;">N/A</span>
                        @endif
                    </td>
                    <td class="enrollment-date">{{ $enroll->enrollment_date->format('M d, Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    <div class="summary" style="margin-top: 30px;">
        <h3>Record Statistics</h3>
        <p>
            <strong>Total Records:</strong> {{ $enrolls->count() }}
        </p>
    </div>
    @else
    <div class="no-records">
        <h3>No Enrollment Records Found</h3>
        <p>There are currently no enrollment records matching your criteria.</p>
    </div>
    @endif

    <div class="footer">
        <p>
            This document was automatically generated on {{ $date }} by {{ Auth::guard('admin')->user()->name }} (Admin)<br>
            Student Information and Academic Management System | Confidential Academic Record
        </p>
    </div>
</body>
</html>