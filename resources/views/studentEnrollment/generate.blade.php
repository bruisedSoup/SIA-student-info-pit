<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrollment Records</title>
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

        .no-records {
            text-align: center;
            padding: 50px;
            color: #7f8c8d;
            font-style: italic;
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
        <h1>Enrollment Records</h1>
        <h2>Semester Enrollment Report</h2>
    </div>

    <div class="info-section">
        <div class="info-left">
            <div class="info-item">
                <span class="info-label">Student ID:</span> 
                {{ $enrollments->first()->student->student_id ?? 'N/A' }}
            </div>
            <div class="info-item">
                <span class="info-label">Student Name:</span> 
                {{ $user->name ?? 'N/A' }}
            </div>
            <div class="info-item">
                <span class="info-label">School Year:</span> 
                {{ $school_year ?? 'N/A' }}
            </div>
        </div>
        <div class="info-right">
            <div class="info-item">
                <span class="info-label">Report Generated:</span> 
                {{ now()->format('F j, Y') }}
            </div>
        </div>
    </div>

    @if($enrollments->count() > 0)
        <div class="summary">
            <h3>Enrollment Summary</h3>
            <p>This report contains all enrollment records for the above student during {{ $school_year ?? 'N/A' }}, {{ $semester ?? 'N/A' }} semester.</p>
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Subject Code</th>
                        <th style="width: 25%;">Subject</th>
                        <th style="width: 20%;">Instructor</th>
                        <th style="width: 10%;">School Year</th>
                        <th style="width: 8%;">Semester</th>
                        <th style="width: 12%;">Enrollment Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($enrollments as $enrollment)
                        <tr>
                            <td class="subject-code">
                                {{ $enrollment->teachingLoad->subject->subject_code ?? 'N/A' }}
                            </td>
                            <td>
                                {{ $enrollment->teachingLoad->subject->subject_name ?? 'N/A' }}
                            </td>
                            <td class="instructor-name">
                                {{ $enrollment->teachingLoad->instructor->firstname ?? 'N/A' }} 
                                {{ $enrollment->teachingLoad->instructor->lastname ?? '' }}
                            </td>
                            <td style="text-align: center;">
                                {{ $enrollment->teachingLoad->school_year ?? 'N/A' }}
                            </td>
                            <td style="text-align: center;">
                                {{ $enrollment->teachingLoad->semester ?? 'N/A' }}
                            </td>
                            <td class="enrollment-date">
                                {{ $enrollment->enrollment_date->format('M d, Y') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary" style="margin-top: 30px;">
            <h3>Record Statistics</h3>
            <p>
                <strong>Total Enrollments:</strong> {{ $enrollments->count() }} | 
                <strong>Academic Period:</strong> {{ $school_year ?? 'N/A' }}, {{ $semester ?? 'N/A' }} Semester
            </p>
        </div>
    @else
        <div class="no-records">
            <h3>No Enrollment Records Found</h3>
            <p>There are currently no enrollment records available for this student in the specified semester.</p>
        </div>
    @endif

    <div class="footer">
        <p>
            This document was automatically generated on {{ now()->format('F j, Y') }}.<br>
            {{ config('app.name') }} | Confidential Academic Record
        </p>
    </div>
</body>
</html>