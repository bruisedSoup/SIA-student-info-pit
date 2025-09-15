<!--<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Assign New Teaching Load') }}
            </h2>
            <a href="{{ route('loads.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:bg-gray-700 dark:focus:bg-white active:bg-gray-900 dark:active:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('loads.store') }}" method="POST">
                        @csrf
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">-->
                            <!-- Department Dropdown -->
                            <!--<div class="mb-4">
                                <x-input-label for="department" :value="__('Department')" />
                                <select name="department" id="department" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 text-gray-900 dark:text-white bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="">Select Department</option>
                                    @foreach($departments as $department)
                                        <option value="{{ $department->department }}" {{ old('department') == $department->department ? 'selected' : '' }}>
                                            {{ $department->department }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>-->

                            <!-- Instructor Dropdown -->
                            <!--<div class="mb-4">
                                <x-input-label for="instructor_id" :value="__('Instructor')" />
                                <select name="instructor_id" id="instructor_id" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 text-gray-900 dark:text-white bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="">Select Instructor</option>
                                    @foreach($instructors->groupBy('department') as $department => $group)
                                        <optgroup label="{{ $department }}">
                                            @foreach($group as $instructor)
                                                <option 
                                                    value="{{ $instructor->instructor_id }}" 
                                                    data-department="{{ $instructor->department }}"
                                                    {{ old('instructor_id') == $instructor->instructor_id ? 'selected' : '' }}
                                                >
                                                    {{ $instructor->full_name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                            </div>-->


                            <!-- Subject Dropdown -->
                            <!--<div class="mb-4">
                                <x-input-label for="subject_code" :value="__('Subject')" />
                                <select name="subject_code" id="subject_code" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 text-gray-900 dark:text-white bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="">Select Subject</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->subject_code }}" {{ old('subject_code') == $subject->subject_code ? 'selected' : '' }}>
                                            {{ $subject->subject_code }} - {{ $subject->subject_name }} ({{ $subject->units }} units)
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('subject_code')" class="mt-2" />
                            </div>-->

                            <!-- Semester Dropdown -->
                            <!--<div class="mb-4">
                                <x-input-label for="semester" :value="__('Semester')" />
                                <select name="semester" id="semester" class="mt-1 block w-full rounded-md shadow-sm border-gray-300 text-gray-900 dark:text-white bg-white dark:bg-gray-800 border-gray-300 dark:border-gray-600 focus:ring-indigo-500 focus:border-indigo-500" required>
                                    <option value="">Select Semester</option>
                                    <option value="1st Semester" {{ old('semester') == '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                    <option value="2nd Semester" {{ old('semester') == '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                    <option value="Summer" {{ old('semester') == 'Summer' ? 'selected' : '' }}>Summer</option>
                                </select>
                                <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                            </div>-->

                            <!-- School Year Input -->
                            <!--<div class="mb-4">
                                <x-input-label for="school_year" :value="__('School Year')" />
                                <x-text-input id="school_year" name="school_year" type="text" class="mt-1 block w-full" 
                                    placeholder="e.g. 2023-2024" value="{{ old('school_year') }}" required />
                                <x-input-error :messages="$errors->get('school_year')" class="mt-2" />
                            </div>
                        </div>-->

                        <!--<div class="flex items-center justify-end mt-6 space-x-4">
                            <x-secondary-button onclick="window.location='{{ route('loads.index') }}'">
                                {{ __('Cancel') }}
                            </x-secondary-button>
                            <x-primary-button>
                                {{ __('Assign Load') }}
                            </x-primary-button>
                        </div>

                        @push('scripts')
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const departmentSelect = document.getElementById('department');
                                    const instructorSelect = document.getElementById('instructor_id');

                                    function filterInstructors() {
                                        const selectedDepartment = departmentSelect.value;
                                        const optgroups = instructorSelect.querySelectorAll('optgroup');
                                        
                                        // First hide all optgroups and their options
                                        optgroups.forEach(optgroup => {
                                            optgroup.style.display = 'none';
                                            const options = optgroup.querySelectorAll('option');
                                            options.forEach(option => {
                                                option.style.display = 'none';
                                            });
                                        });
                                        
                                        // Show the default option
                                        const defaultOption = instructorSelect.querySelector('option[value=""]');
                                        if (defaultOption) {
                                            defaultOption.style.display = '';
                                        }
                                        
                                        // Show matching optgroups and their options
                                        if (selectedDepartment) {
                                            const matchingOptgroups = instructorSelect.querySelectorAll(`optgroup[label="${selectedDepartment}"]`);
                                            
                                            matchingOptgroups.forEach(optgroup => {
                                                optgroup.style.display = '';
                                                const options = optgroup.querySelectorAll('option');
                                                options.forEach(option => {
                                                    option.style.display = '';
                                                });
                                            });
                                        } else {
                                            // If no department selected, show all
                                            optgroups.forEach(optgroup => {
                                                optgroup.style.display = '';
                                                const options = optgroup.querySelectorAll('option');
                                                options.forEach(option => {
                                                    option.style.display = '';
                                                });
                                            });
                                        }
                                        
                                        // Reset selection if the current selection is hidden
                                        if (instructorSelect.selectedIndex !== -1) {
                                            const selectedOption = instructorSelect.options[instructorSelect.selectedIndex];
                                            if (selectedOption.style.display === 'none' || 
                                                (selectedOption.parentElement.tagName === 'OPTGROUP' && 
                                                selectedOption.parentElement.style.display === 'none')) {
                                                instructorSelect.value = '';
                                            }
                                        }
                                    }

                                    // Initial filter
                                    filterInstructors();

                                    // Filter when department changes
                                    departmentSelect.addEventListener('change', filterInstructors);
                                });
                            </script>
                        @endpush
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>-->