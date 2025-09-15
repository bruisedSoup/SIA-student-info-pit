<x-app-layout>
    <x-slot name="header">
        @auth('web')
            <h2 class="font-semibold text-xl text-white leading-tight">
                Welcome, {{ Auth::guard('web')->user()->name }} (Student)
            </h2>
        @else
            <script>window.location = "/login";</script>
        @endauth
    </x-slot>

    <!-- Main Content -->
    <div class="py-6 overflow-y-auto h-[calc(100vh-8rem)] bg-dashboard-gradient">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Student Dashboard Cards -->
            <div class="p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Enrollments Card -->
                    <a href="{{ route('studentEnrollment.index') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                        <div class="flex items-center mb-3">
                            <div class="p-2 rounded-md bg-blue-100/50 dark:bg-blue-900/20 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <h4 class="font-medium text-gray-800 dark:text-white">Enrollments</h4>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">View and manage your course enrollment records</p>
                        <span class="inline-flex items-center text-sm text-blue-600 dark:text-blue-400 font-medium">
                            View Details <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </a>

                    <!-- Profile Card -->
                    <a href="{{ route('profile.edit') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                        <div class="flex items-center mb-3">
                            <div class="p-2 rounded-md bg-red-100/50 dark:bg-red-900/20 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            <h4 class="font-medium text-gray-800 dark:text-white">Student Profile</h4>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">View and manage your student user account</p>
                        <span class="inline-flex items-center text-sm text-red-600 dark:text-red-400 font-medium">
                            View Details <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </a>

                    <!-- Class Schedule Card -->
                    <a href="{{ route('studentEnrollment.schedule') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                        <div class="flex items-center mb-3">
                            <div class="p-2 rounded-md bg-green-100/50 dark:bg-green-900/20 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <h4 class="font-medium text-gray-800 dark:text-white">Class Schedule</h4>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">View your current class schedule and timetable</p>
                        <span class="inline-flex items-center text-sm text-green-600 dark:text-green-400 font-medium">
                            View Details <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    </a>

                    <!-- Grades Card -->
                    <!--<div class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4">
                        <div class="flex items-center mb-3">
                            <div class="p-2 rounded-md bg-purple-100/50 dark:bg-purple-900/20 mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <h4 class="font-medium text-gray-800 dark:text-white">Grades</h4>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Check your academic performance and grades</p>
                        <span class="inline-flex items-center text-sm text-purple-600 dark:text-purple-400 font-medium">
                            Coming Soon
                        </span>
                    </div>-->

                    <!-- You can add more cards here following the same pattern -->
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <!-- Load Chart.js first -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        
        <!-- Then load specific demo -->
        <script src="{{ asset('vendor/sb-admin/assets/demo/chart-area-demo.js') }}"></script>
    @endpush
</x-app-layout>