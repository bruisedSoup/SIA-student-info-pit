<x-admin-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Enrollment Management') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.enroll.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 dark:hover:bg-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    <i class="fas fa-plus mr-2"></i> Add New
                </a>
                <a href="{{ route('admin.enroll.exportPDF') }}" target="_blank"
                   class="inline-flex items-center px-4 py-2 bg-red-600 dark:bg-red-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 dark:hover:bg-red-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    <i class="fas fa-file-pdf mr-2"></i> Export All
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6 overflow-y-auto h-[calc(100vh-8rem)] bg-dashboard-gradient">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if ($message = Session::get('success'))
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4 dark:bg-green-900 dark:border-green-700 dark:text-green-100" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @endif
                    
                    @if ($message = Session::get('error'))
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 dark:bg-red-900 dark:border-red-700 dark:text-red-100" role="alert">
                            <p>{{ $message }}</p>
                        </div>
                    @endif

                    <!-- Search Form - Updated with separate lines -->
                    <div class="mb-4 space-y-3">
                        <form action="{{ route('admin.enroll.index') }}" method="GET">
                            <!-- Student Search -->
                            <div class="flex mb-2">
                                <input type="text" name="search" placeholder="Search by student name or ID..." 
                                       class="rounded-l-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 flex-grow"
                                       value="{{ request('search') }}">
                                <button type="submit" name="search_type" value="student"
                                        class="bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            
                            <!-- Subject Search -->
                            <div class="flex mb-2">
                                <input type="text" name="subject" placeholder="Search by subject code..." 
                                       class="rounded-l-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 flex-grow"
                                       value="{{ request('subject') }}">
                                <button type="submit" name="search_type" value="subject"
                                        class="bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            
                            <!-- Instructor Search -->
                            <div class="flex">
                                <input type="text" name="instructor" placeholder="Search by instructor name..." 
                                       class="rounded-l-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 flex-grow"
                                       value="{{ request('instructor') }}">
                                <button type="submit" name="search_type" value="instructor"
                                        class="bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            
                            <!-- Clear All Button (shown when any search is active) -->
                            @if(request()->hasAny(['search', 'subject', 'instructor']))
                            <div class="flex justify-end mt-2">
                                <a href="{{ route('admin.enroll.index') }}" 
                                   class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-gray-500 text-sm">
                                    <i class="fas fa-times mr-2"></i> Clear All Filters
                                </a>
                            </div>
                            @endif
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">#</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <a href="{{ route('admin.enroll.index', ['sort' => 'student_id', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', ...request()->except('sort', 'direction')]) }}">
                                            Student Name {!! request('sort') == 'student_id' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Student ID</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <a href="{{ route('admin.enroll.index', ['sort' => 'load_id', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', ...request()->except('sort', 'direction')]) }}">
                                            Subject {!! request('sort') == 'load_id' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Instructor</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">School Year</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Semester</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <a href="{{ route('admin.enroll.index', ['sort' => 'enrollment_date', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', ...request()->except('sort', 'direction')]) }}">
                                            Enrollment Date {!! request('sort') == 'enrollment_date' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                                @forelse ($enrolls as $index => $enroll)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $enrolls->firstItem() + $index }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($enroll->student)
                                                {{ $enroll->student->firstname }} {{ $enroll->student->lastname }}
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">Student not found</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap font-mono">{{ $enroll->student_id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($enroll->teachingLoad && $enroll->teachingLoad->subject)
                                                {{ $enroll->teachingLoad->subject->subject_code }} - 
                                                {{ $enroll->teachingLoad->subject->description }}
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">Subject not found</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($enroll->teachingLoad && $enroll->teachingLoad->instructor)
                                                {{ $enroll->teachingLoad->instructor->firstname }} 
                                                {{ $enroll->teachingLoad->instructor->lastname }}
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">Instructor not found</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($enroll->teachingLoad)
                                                {{ $enroll->teachingLoad->school_year }}
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($enroll->teachingLoad)
                                                {{ $enroll->teachingLoad->semester }}
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500">N/A</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $enroll->enrollment_date->format('M d, Y') }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.enroll.edit', $enroll->enroll_id) }}" 
                                                   class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-300"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.enroll.destroy', $enroll->enroll_id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
                                                            onclick="return confirm('Are you sure you want to delete this enrollment?')"
                                                            title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                            No enrollment records found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $enrolls->withQueryString()->links() }}
                    </div>
                    
                    <!-- Print Filtered Button -->
                    @if(request()->hasAny(['search', 'subject', 'instructor']))
                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('admin.enroll.generatePDF') }}?search={{ request('search') }}&subject={{ request('subject') }}&instructor={{ request('instructor') }}" 
                           target="_blank"
                           class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500">
                            <i class="fas fa-print mr-2"></i> Print Filtered Records
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-admin-app-layout>