<x-admin-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                @auth('admin')
                    Welcome, {{ Auth::guard('admin')->user()->name }} (Admin)
                @else
                    <script>window.location = "auth/login";</script>
                @endauth
            </h2>
        </div>
    </x-slot>

    <!-- Main Content -->
    <div class="py-6 overflow-y-auto h-[calc(100vh-8rem)] bg-dashboard-gradient">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <!-- Dashboard Stats Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Students Stat Card -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm overflow-hidden shadow-sm sm:rounded-lg border border-white/20">
                    <div class="p-6 flex items-center">
                        <div class="p-2 rounded-md bg-blue-100/50 dark:bg-blue-900/20 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Students</p>
                            <p class="text-2xl font-semibold text-gray-800 dark:text-white">{{ \App\Models\Student::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Enrollments Stat Card -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm overflow-hidden shadow-sm sm:rounded-lg border border-white/20">
                    <div class="p-6 flex items-center">
                        <div class="p-3 rounded-full bg-green-100/50 dark:bg-green-900/20 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Enrollments</p>
                            <p class="text-2xl font-semibold text-gray-800 dark:text-white">{{ \App\Models\Enroll::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Instructors Stat Card -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm overflow-hidden shadow-sm sm:rounded-lg border border-white/20">
                    <div class="p-6 flex items-center">
                        <div class="p-3 rounded-full bg-yellow-100/50 dark:bg-yellow-900/20 mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Instructors</p>
                            <p class="text-2xl font-semibold text-gray-800 dark:text-white">{{ \App\Models\Instructor::count() }}</p>
                        </div>
                    </div>
                </div>

                <!-- Subjects Stat Card -->
                <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm overflow-hidden shadow-sm sm:rounded-lg border border-white/20">
                    <div class="p-6 flex items-center">
                        <div class="p-2 rounded-md bg-indigo-100/50 dark:bg-indigo-900/20 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Subjects</p>
                            <p class="text-2xl font-semibold text-gray-800 dark:text-white">{{ \App\Models\Subject::count() }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Management Cards -->
            <div class="bg-white/80 dark:bg-gray-800/80 backdrop-blur-sm overflow-hidden shadow-sm sm:rounded-lg border border-white/20">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-white mb-6">Management Dashboard</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
                        <!-- Students Card -->
                        <a href="{{ route('admin.students.index') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-md bg-blue-100/50 dark:bg-blue-900/20 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                    </svg>
                                </div>
                                <h4 class="font-medium text-gray-800 dark:text-white">Students</h4>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Manage student records and information</p>
                            <span class="inline-flex items-center text-sm text-blue-600 dark:text-blue-400 font-medium">
                                Manage <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </a>

                        <!-- Enrollments Card -->
                        <a href="{{ route('admin.enroll.index') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-md bg-green-100/50 dark:bg-green-900/20 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                    </svg>
                                </div>
                                <h4 class="font-medium text-gray-800 dark:text-white">Enrollments</h4>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Handle course registrations and records</p>
                            <span class="inline-flex items-center text-sm text-green-600 dark:text-green-400 font-medium">
                                Manage <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </a>

                        <!-- Subjects Card -->
                        <a href="{{ route('admin.subjects.index') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-md bg-indigo-100/50 dark:bg-indigo-900/20 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-indigo-600 dark:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                    </svg>
                                </div>
                                <h4 class="font-medium text-gray-800 dark:text-white">Subjects</h4>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Manage curriculum and course offerings</p>
                            <span class="inline-flex items-center text-sm text-indigo-600 dark:text-indigo-400 font-medium">
                                Manage <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </a>

                        <!-- Loads Card -->
                        <a href="{{ route('admin.loads.index') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-md bg-yellow-100/50 dark:bg-yellow-900/20 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-yellow-600 dark:text-yellow-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z" />
                                    </svg>
                                </div>
                                <h4 class="font-medium text-gray-800 dark:text-white">Loads</h4>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Handle teaching assignments and schedules</p>
                            <span class="inline-flex items-center text-sm text-yellow-600 dark:text-yellow-400 font-medium">
                                Manage <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </a>

                        <!-- Instructors Card -->
                        <a href="{{ route('admin.instructors.index') }}" class="block bg-white/90 dark:bg-gray-700/90 backdrop-blur-sm border border-white/20 dark:border-gray-600 rounded-lg p-4 hover:shadow-md transition-all hover:scale-[1.02]">
                            <div class="flex items-center mb-3">
                                <div class="p-2 rounded-md bg-purple-100/50 dark:bg-purple-900/20 mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <h4 class="font-medium text-gray-800 dark:text-white">Instructors</h4>
                            </div>
                            <p class="text-sm text-gray-600 dark:text-gray-300 mb-3">Manage faculty information and profiles</p>
                            <span class="inline-flex items-center text-sm text-purple-600 dark:text-purple-400 font-medium">
                                Manage <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                            </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-admin-app-layout>