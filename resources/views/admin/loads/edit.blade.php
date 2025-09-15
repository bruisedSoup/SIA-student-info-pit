<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Teaching Load') }} #{{ $load->id }}
            </h2>
            <a href="{{ route('admin.loads.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i> Back to Loads
            </a>
        </div>
    </x-slot>

    <div class="py-6 overflow-y-auto h-[calc(100vh-8rem)] bg-dashboard-gradient">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    @if ($errors->any())
                        <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 dark:bg-red-900 dark:border-red-700 dark:text-red-100" role="alert">
                            <p class="font-bold"><i class="fas fa-exclamation-triangle mr-2"></i> Validation Errors</p>
                            <ul class="list-disc pl-5 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.loads.update', $load->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Instructor Dropdown -->
                            <div>
                                <x-input-label for="instructor_id" :value="__('Instructor *')" />
                                <select name="instructor_id" id="instructor_id" 
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                    required>
                                    <option value="">Select Instructor</option>
                                    @foreach($instructors as $department => $group)
                                        <optgroup label="{{ $department }}">
                                            @foreach($group as $instructor)
                                                <option value="{{ $instructor->instructor_id }}" 
                                                    {{ (old('instructor_id') == $instructor->instructor_id || (!old('instructor_id') && $load->instructor_id == $instructor->instructor_id)) ? 'selected' : '' }}>
                                                    {{ $instructor->full_name }}
                                                </option>
                                            @endforeach
                                        </optgroup>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('instructor_id')" class="mt-2" />
                            </div>

                            <!-- Subject Dropdown -->
                            <div>
                                <x-input-label for="subject_code" :value="__('Subject *')" />
                                <select name="subject_code" id="subject_code" 
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                    required>
                                    <option value="">Select Subject</option>
                                    @foreach($subjects as $subject)
                                        <option value="{{ $subject->subject_code }}" 
                                            {{ old('subject_code', $load->subject_code) == $subject->subject_code ? 'selected' : '' }}>
                                            {{ $subject->subject_code }} - {{ $subject->subject_name }} ({{ $subject->units }} units)
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('subject_code')" class="mt-2" />
                            </div>

                            <!-- Semester Dropdown -->
                            <div>
                                <x-input-label for="semester" :value="__('Semester *')" />
                                <select name="semester" id="semester" 
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                    required>
                                    <option value="1st Semester" {{ old('semester', $load->semester) == '1st Semester' ? 'selected' : '' }}>1st Semester</option>
                                    <option value="2nd Semester" {{ old('semester', $load->semester) == '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
                                    <option value="Summer" {{ old('semester', $load->semester) == 'Summer' ? 'selected' : '' }}>Summer</option>
                                </select>
                                <x-input-error :messages="$errors->get('semester')" class="mt-2" />
                            </div>

                            <!-- School Year Input -->
                            <div>
                                <x-input-label for="school_year" :value="__('School Year *')" />
                                <x-text-input id="school_year" name="school_year" type="text" 
                                    class="mt-1 block w-full" 
                                    placeholder="e.g. 2023-2024" 
                                    value="{{ old('school_year', $load->school_year) }}" 
                                    required />
                                <x-input-error :messages="$errors->get('school_year')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6 space-x-4">  
                            <x-secondary-button onclick="window.location='{{ route('admin.loads.index') }}'">
                                <i class="fas fa-times mr-2"></i> Cancel
                            </x-secondary-button>
                            <x-primary-button>
                                <i class="fas fa-save mr-2"></i> Update Load
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>