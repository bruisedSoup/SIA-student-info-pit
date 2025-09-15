<x-admin-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Instructors Management') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('admin.instructors.create') }}" 
                   class="inline-flex items-center px-4 py-2 bg-blue-600 dark:bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 dark:hover:bg-blue-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                    <i class="fas fa-plus mr-2"></i> Add New
                </a>
                <a href="{{ route('admin.instructors.exportPDF') }}" target="_blank"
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

                    <!-- Search Form - Updated with separate lines -->
                    <div class="mb-4 space-y-3">
                        <form action="{{ route('admin.instructors.index') }}" method="GET">
                            <!-- Name/ID Search -->
                            <div class="flex mb-2">
                                <input type="text" name="search" placeholder="Search by name or ID..." 
                                       class="rounded-l-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 flex-grow"
                                       value="{{ request('search') }}">
                                <button type="submit" name="search_type" value="name"
                                        class="bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            
                            <!-- Department Search -->
                            <div class="flex">
                                <input type="text" name="department" placeholder="Search by department..." 
                                       class="rounded-l-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 focus:border-indigo-500 focus:ring-indigo-500 flex-grow"
                                       value="{{ request('department') }}">
                                <button type="submit" name="search_type" value="department"
                                        class="bg-indigo-600 text-white px-4 py-2 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                            
                            <!-- Clear All Button (shown when either search is active) -->
                            @if(request()->hasAny(['search', 'department']))
                            <div class="flex justify-end mt-2">
                                <a href="{{ route('admin.instructors.index') }}" 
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
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <a href="{{ route('admin.instructors.index', ['sort' => 'instructor_id', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search'), 'department' => request('department')]) }}">
                                            Instructor ID {!! request('sort') == 'instructor_id' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <a href="{{ route('admin.instructors.index', ['sort' => 'lastname', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search'), 'department' => request('department')]) }}">
                                            Last Name {!! request('sort') == 'lastname' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <a href="{{ route('admin.instructors.index', ['sort' => 'firstname', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search'), 'department' => request('department')]) }}">
                                            First Name {!! request('sort') == 'firstname' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                        <a href="{{ route('admin.instructors.index', ['sort' => 'department', 'direction' => request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search'), 'department' => request('department')]) }}">
                                            Department {!! request('sort') == 'department' ? (request('direction') == 'asc' ? '↑' : '↓') : '' !!}
                                        </a>
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Email</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                                @forelse ($instructors as $instructor)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap font-mono">{{ $instructor->instructor_id }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $instructor->lastname }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $instructor->firstname }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $instructor->department }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap">{{ $instructor->email }}</td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('admin.instructors.edit', $instructor->id) }}" 
                                                   class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-300"
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.instructors.destroy', $instructor->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="text-red-600 dark:text-red-400 hover:text-red-800 dark:hover:text-red-300"
                                                            onclick="return confirm('Are you sure you want to delete this instructor?')"
                                                            title="Delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                            No instructors found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-4">
                        {{ $instructors->withQueryString()->links() }}
                    </div>

                    <!-- Print Filtered Button -->
                    @if(request()->hasAny(['search', 'department']))
                    <div class="mt-6 flex justify-end">
                        <a href="{{ route('admin.instructors.generatePDF') }}?search={{ request('search') }}&department={{ request('department') }}" 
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