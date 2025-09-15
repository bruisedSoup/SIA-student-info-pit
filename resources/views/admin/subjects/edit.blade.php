<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Edit Subject') }}: {{ $subject->subject_code }}
            </h2>
            <a href="{{ route('admin.subjects.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-gray-800 dark:bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-white dark:text-gray-800 uppercase tracking-widest hover:bg-gray-700 dark:hover:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                <i class="fas fa-arrow-left mr-2"></i> Back to Subjects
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

                    <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Subject Code -->
                            <div>
                                <x-input-label for="subject_code" :value="__('Subject Code *')" />
                                <x-text-input id="subject_code" class="block mt-1 w-full" type="text" 
                                    name="subject_code" :value="old('subject_code', $subject->subject_code)" 
                                    required placeholder="e.g. CS101" />
                                <x-input-error :messages="$errors->get('subject_code')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Unique code for the subject
                                </p>
                            </div>

                            <!-- Subject Name -->
                            <div>
                                <x-input-label for="subject_name" :value="__('Subject Name *')" />
                                <x-text-input id="subject_name" class="block mt-1 w-full" type="text" 
                                    name="subject_name" :value="old('subject_name', $subject->subject_name)" 
                                    required placeholder="e.g. Introduction to Computer Science" />
                                <x-input-error :messages="$errors->get('subject_name')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Full name of the subject
                                </p>
                            </div>

                            <!-- Units -->
                            <div>
                                <x-input-label for="units" :value="__('Units *')" />
                                <x-text-input id="units" class="block mt-1 w-full" type="number" min="1" max="10"
                                    name="units" :value="old('units', $subject->units)" 
                                    required placeholder="e.g. 3" />
                                <x-input-error :messages="$errors->get('units')" class="mt-2" />
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Number of units (1-10)
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-6">
                            <x-primary-button class="ml-4">
                                <i class="fas fa-save mr-2"></i> {{ __('Update Subject') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>