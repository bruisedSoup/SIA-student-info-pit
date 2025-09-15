<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Schedule</title>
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
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 24px;
            margin: 0 0 5px 0;
            color: #2c3e50;
        }

        .header h2 {
            font-size: 18px;
            margin: 0;
            color: #34495e;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 15px;
            padding: 10px;
            border-radius: 5px;
            background-color: #f8f9fa;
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

        .schedule-info {
            margin-bottom: 15px;
            text-align: center;
            font-weight: bold;
            color: #2c3e50;
            font-size: 14px;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
            margin-top: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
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

        .subject-code {
            font-family: 'Courier New', monospace;
            font-weight: bold;
            color: #e74c3c;
        }

        .instructor-name {
            color: #27ae60;
        }

        .time-slot {
            font-weight: bold;
            color: #8e44ad;
        }

        .room {
            font-style: italic;
            color: #3498db;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
            border-top: 1px solid #ddd;
            padding-top: 10px;
            font-size: 10px;
            color: #7f8c8d;
        }

        .no-schedule {
            text-align: center;
            padding: 50px;
            color: #7f8c8d;
            font-style: italic;
        }

        .days-header th {
            background-color: #2980b9;
        }

        .time-header {
            background-color: #2c3e50 !important;
        }

        @media print {
            body {
                margin: 0;
                padding: 10px;
            }
            
            .table-container {
                overflow-x: visible;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Class Schedule</h1>
        <h2>{{ $school_year }} - {{ ucfirst($semester) }} Semester</h2>
    </div>

    <div class="info-section">
        <div class="info-left">
            <div class="info-item">
                <span class="info-label">Student Name:</span> 
                {{ $user->name ?? 'N/A' }}
            </div>
            <div class="info-item">
                <span class="info-label">Student ID:</span> 
                {{ $enrollments->first()->student->student_id ?? 'N/A' }}
            </div>
        </div>
        <div class="info-right">
            <div class="info-item">
                <span class="info-label">Report Generated:</span> 
                {{ $generated_at }}
            </div>
            <div class="info-item">
                <span class="info-label">Total Subjects:</span> 
                {{ $enrollments->count() }}
            </div>
        </div>
    </div>

    @if($enrollments->count() > 0)
        <div class="schedule-info">
            Official Class Schedule for {{ $school_year }} - {{ ucfirst($semester) }} Semester
        </div>

        <!-- Detailed List View -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 12%;">Subject Code</th>
                        <th style="width: 20%;">Subject Name</th>
                        <th style="width: 10%;">Units</th>
                        <th style="width: 15%;">Schedule</th>
                        <th style="width: 15%;">Room</th>
                        <th style="width: 18%;">Instructor</th>
                        <th style="width: 10%;">Section</th>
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
                            <td style="text-align: center;">
                                {{ $enrollment->teachingLoad->subject->units ?? 'N/A' }}
                            </td>
                            <td class="time-slot">
                                {{ $enrollment->teachingLoad->schedule ?? 'TBA' }}
                            </td>
                            <td class="room">
                                {{ $enrollment->teachingLoad->room ?? 'TBA' }}
                            </td>
                            <td class="instructor-name">
                                {{ $enrollment->teachingLoad->instructor->firstname ?? 'N/A' }} 
                                {{ $enrollment->teachingLoad->instructor->lastname ?? '' }}
                            </td>
                            <td style="text-align: center;">
                                {{ $enrollment->teachingLoad->section ?? 'N/A' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Weekly Calendar View -->
        <div class="schedule-info" style="margin-top: 30px;">
            Weekly Schedule Overview
        </div>

        <div class="table-container">
            <table>
                <thead>
                    <tr class="days-header">
                        <th class="time-header">Time</th>
                        <th>Monday</th>
                        <th>Tuesday</th>
                        <th>Wednesday</th>
                        <th>Thursday</th>
                        <th>Friday</th>
                        <th>Saturday</th>
                    </tr>
                </thead>
                <tbody>
                    <!-- This is a simplified version - you would need to implement actual time slot parsing -->
                    @foreach(['07:00-08:00', '08:00-09:00', '09:00-10:00', '10:00-11:00', '11:00-12:00', '12:00-13:00', '13:00-14:00', '14:00-15:00', '15:00-16:00', '16:00-17:00'] as $time)
                        <tr>
                            <td class="time-header">{{ $time }}</td>
                            @foreach(['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $day)
                                <td>
                                    @foreach($enrollments as $enrollment)
                                        @if(str_contains($enrollment->teachingLoad->schedule ?? '', $day) && 
                                           str_contains($enrollment->teachingLoad->schedule ?? '', substr($time, 0, 5)))
                                            <div class="subject-code">{{ $enrollment->teachingLoad->subject->subject_code }}</div>
                                            <div class="room">{{ $enrollment->teachingLoad->room ?? 'TBA' }}</div>
                                            <div class="instructor-name">
                                                {{ $enrollment->teachingLoad->instructor->firstname[0] }}. 
                                                {{ $enrollment->teachingLoad->instructor->lastname }}
                                            </div>
                                        @endif
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary" style="margin-top: 20px; text-align: center; padding: 10px; background-color: #ecf0f1; border-radius: 5px;">
            <p>
                <strong>Total Units:</strong> {{ $enrollments->sum(function($e) { return $e->teachingLoad->subject->units ?? 0; }) }} |
                <strong>Total Classes:</strong> {{ $enrollments->count() }}
            </p>
        </div>
    @else
        <div class="no-schedule">
            <h3>No Classes Scheduled</h3>
            <p>There are currently no classes scheduled for {{ $school_year }} - {{ ucfirst($semester) }} Semester.</p>
        </div>
    @endif

    <div class="footer">
        <p>
            This document was automatically generated on {{ $generated_at }}.<br>
            Student Information System | Official Class Schedule
        </p>
    </div>
</body>
</html>