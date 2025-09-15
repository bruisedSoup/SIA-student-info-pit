<x-admin-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Enrollment') }}
            </h2>
            <a href="{{ route('admin.enroll.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i> Back to List
            </a>
        </div>
    </x-slot>

    <div class="py-6 overflow-y-auto h-[calc(100vh-8rem)] bg-dashboard-gradient">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    <form action="{{ route('admin.enroll.update', $enroll->enroll_id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Student Selection -->
                            <div>
                                <x-input-label for="student_id" :value="__('Select Student *')" />
                                <select id="student_id" name="student_id" 
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                    required>
                                    <option value="">Choose a Student</option>
                                    @foreach($students as $student)
                                        <option value="{{ $student->student_id }}" 
                                            {{ old('student_id', $enroll->student_id) == $student->student_id ? 'selected' : '' }}>
                                            {{ $student->student_id }} - {{ $student->firstname }} {{ $student->lastname }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('student_id')" class="mt-2" />
                            </div>

                            <!-- Teaching Load Selection -->
                            <div>
                                <x-input-label for="load_id" :value="__('Select Teaching Load *')" />
                                <select id="load_id" name="load_id" 
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                    required>
                                    <option value="">Choose a Teaching Load</option>
                                    @foreach($loads as $load)
                                        <option value="{{ $load->id }}" 
                                            {{ old('load_id', $enroll->load_id) == $load->id ? 'selected' : '' }}>
                                            {{ $load->subject->subject_code }} - {{ $load->subject->description }}
                                            ({{ $load->instructor->firstname }} {{ $load->instructor->lastname }})
                                            - {{ $load->school_year }} {{ $load->semester }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('load_id')" class="mt-2" />
                            </div>

                            <!-- Student User Account Selection -->
                            <div>
                                <x-input-label for="user_id" :value="__('Student User Account *')" />
                                <select id="user_id" name="user_id" 
                                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" 
                                    required>
                                    <option value="">Select Student User Account</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" 
                                            {{ old('user_id', $enroll->user_id) == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }} ({{ $user->email }})
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('user_id')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    This is the student's login account, separate from their student profile.
                                </p>
                            </div>

                            <!-- Enrollment Date -->
                            <div>
                                <x-input-label for="enrollment_date" :value="__('Enrollment Date *')" />
                                <x-text-input id="enrollment_date" name="enrollment_date" type="date" 
                                    class="mt-1 block w-full" 
                                    value="{{ old('enrollment_date', $enroll->enrollment_date->format('Y-m-d')) }}" 
                                    required />
                                <x-input-error :messages="$errors->get('enrollment_date')" class="mt-2" />
                            </div>
                        </div>

                        <!-- Additional Information Section -->
                        <div class="mt-8 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
                                <i class="fas fa-info-circle mr-2"></i> Enrollment Information
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div>
                                    <span class="font-medium text-gray-600 dark:text-gray-400">Selected Student:</span>
                                    <span id="selected-student-info" class="ml-2 text-gray-800 dark:text-gray-200">
                                        @if($enroll->student)
                                            {{ $enroll->student->student_id }} - {{ $enroll->student->firstname }} {{ $enroll->student->lastname }}
                                        @else
                                            No student selected
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600 dark:text-gray-400">Selected Subject:</span>
                                    <span id="selected-subject-info" class="ml-2 text-gray-800 dark:text-gray-200">
                                        @if($enroll->teachingLoad && $enroll->teachingLoad->subject)
                                            {{ $enroll->teachingLoad->subject->subject_code }} - {{ $enroll->teachingLoad->subject->description }}
                                        @else
                                            No subject selected
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600 dark:text-gray-400">Instructor:</span>
                                    <span id="selected-instructor-info" class="ml-2 text-gray-800 dark:text-gray-200">
                                        @if($enroll->teachingLoad && $enroll->teachingLoad->instructor)
                                            {{ $enroll->teachingLoad->instructor->firstname }} {{ $enroll->teachingLoad->instructor->lastname }}
                                        @else
                                            No instructor selected
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600 dark:text-gray-400">Academic Period:</span>
                                    <span id="selected-period-info" class="ml-2 text-gray-800 dark:text-gray-200">
                                        @if($enroll->teachingLoad)
                                            {{ $enroll->teachingLoad->school_year }} {{ $enroll->teachingLoad->semester }}
                                        @else
                                            No period selected
                                        @endif
                                    </span>
                                </div>
                                <div>
                                    <span class="font-medium text-gray-600 dark:text-gray-400">Student User Account:</span>
                                    <span id="selected-user-info" class="ml-2 text-gray-800 dark:text-gray-200">
                                        @if($enroll->user)
                                            {{ $enroll->user->name }} ({{ $enroll->user->email }})
                                        @else
                                            No user account selected
                                        @endif
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6 space-x-4">
                            <x-secondary-button type="button" onclick="window.location='{{ route('admin.enroll.index') }}'">
                                <i class="fas fa-times mr-2"></i> Cancel
                            </x-secondary-button>
                            <x-primary-button>
                                <i class="fas fa-save mr-2"></i> {{ __('Update Enrollment') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for dynamic information display -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const studentSelect = document.getElementById('student_id');
            const loadSelect = document.getElementById('load_id');
            const userSelect = document.getElementById('user_id');
            
            const studentInfo = document.getElementById('selected-student-info');
            const subjectInfo = document.getElementById('selected-subject-info');
            const instructorInfo = document.getElementById('selected-instructor-info');
            const periodInfo = document.getElementById('selected-period-info');
            const userInfo = document.getElementById('selected-user-info');

            // Update student information
            studentSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    studentInfo.textContent = selectedOption.text;
                } else {
                    studentInfo.textContent = 'No student selected';
                }
            });

            // Update load information
            loadSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    const optionText = selectedOption.text;
                    
                    // Parse the option text to extract information
                    const parts = optionText.split(' - ');
                    const subjectCode = parts[0];
                    const subjectDesc = parts[1] ? parts[1].split(' (')[0] : '';
                    
                    // Extract instructor name (between parentheses)
                    const instructorMatch = optionText.match(/\(([^)]+)\)/);
                    const instructorName = instructorMatch ? instructorMatch[1] : '';
                    
                    // Extract academic period (after the last hyphen)
                    const periodMatch = optionText.match(/- ([\d-]+ \w+)$/);
                    const period = periodMatch ? periodMatch[1] : '';
                    
                    subjectInfo.textContent = `${subjectCode} - ${subjectDesc}`;
                    instructorInfo.textContent = instructorName;
                    periodInfo.textContent = period;
                } else {
                    subjectInfo.textContent = 'No subject selected';
                    instructorInfo.textContent = 'No instructor selected';
                    periodInfo.textContent = 'No period selected';
                }
            });

            // Update user account information
            userSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    userInfo.textContent = selectedOption.text;
                } else {
                    userInfo.textContent = 'No user account selected';
                }
            });

            // Set initial values if form has old input
            if (studentSelect.value) {
                studentSelect.dispatchEvent(new Event('change'));
            }
            if (loadSelect.value) {
                loadSelect.dispatchEvent(new Event('change'));
            }
            if (userSelect.value) {
                userSelect.dispatchEvent(new Event('change'));
            }
        });
    </script>
</x-admin-app-layout>