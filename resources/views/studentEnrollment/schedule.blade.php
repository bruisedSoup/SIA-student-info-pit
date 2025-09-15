<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-white leading-tight">
                My Class Schedule
            </h2>
            <a href="{{ route('student-schedule.printSchedule') }}" target="_blank"
                class="inline-flex items-center px-4 py-2 bg-red-600 dark:bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 dark:hover:bg-red-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                <i class="fas fa-file-pdf mr-2"></i> Export
            </a>
        </div>
    </x-slot>

    <div class="py-6 overflow-y-auto h-[calc(100vh-8rem)] bg-dashboard-gradient">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if($enrollments->isNotEmpty())
                        <!-- Current Term Info -->
                        <div class="mb-6 bg-gray-100 dark:bg-gray-700 p-4 rounded-lg">
                            <h3 class="text-lg font-semibold mb-2">Current Term</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">School Year:</p>
                                    <p class="font-medium">{{ $enrollments->first()->teachingLoad->school_year }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300">Semester:</p>
                                    <p class="font-medium">{{ $enrollments->first()->teachingLoad->semester }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Schedule Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Subject Code</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Subject</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Units</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Instructor</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Schedule</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Enrolled Date</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($enrollments as $enrollment)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $enrollment->teachingLoad->subject->subject_code ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $enrollment->teachingLoad->subject->subject_name ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900 dark:text-white">
                                                    {{ $enrollment->teachingLoad->subject->units ?? 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-900 dark:text-white">
                                                    {{ ($enrollment->teachingLoad->instructor->firstname ?? '') . ' ' . ($enrollment->teachingLoad->instructor->lastname ?? '') ?: 'N/A' }}
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    @if(isset($enrollment->teachingLoad->schedule))
                                                        {{ $enrollment->teachingLoad->schedule }}
                                                    @else
                                                        <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded">TBA</span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap">
                                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ $enrollment->enrollment_date ? \Carbon\Carbon::parse($enrollment->enrollment_date)->format('M d, Y') : 'N/A' }}
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Summary Section -->
                        <div class="mt-6 bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg">
                            <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-2">Schedule Summary</h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <span class="text-blue-600 dark:text-blue-300">Total Subjects:</span>
                                    <span class="font-medium ml-1">{{ $enrollments->count() }}</span>
                                </div>
                                <div>
                                    <span class="text-blue-600 dark:text-blue-300">Total Units:</span>
                                    <span class="font-medium ml-1">{{ $enrollments->sum(function($enrollment) { return $enrollment->teachingLoad->subject->units ?? 0; }) }}</span>
                                </div>
                                <div>
                                    <span class="text-blue-600 dark:text-blue-300">Term:</span>
                                    <span class="font-medium ml-1">{{ $enrollments->first()->teachingLoad->school_year }} - {{ $enrollments->first()->teachingLoad->semester }}</span>
                                </div>
                            </div>
                        </div>
                    @else
                        <!-- No Schedule Available -->
                        <div class="text-center py-12">
                            <div class="mx-auto h-12 w-12 text-gray-400 mb-4">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 011-1h6a1 1 0 011 1v4h-8zM8 7h8v10a2 2 0 01-2 2H10a2 2 0 01-2-2V7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">No Schedule Available</h3>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">You don't have any enrolled courses for the current term.</p>
                            <a href="{{ route('student-enrollment.index') }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition ease-in-out duration-150">
                                View All Enrollments
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>