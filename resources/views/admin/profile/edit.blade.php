<x-admin-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Admin Profile') }}
        </h2>
    </x-slot>

    <div class="py-6 overflow-y-auto h-[calc(100vh-8rem)] bg-dashboard-gradient">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Avatar Section -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <!-- Current Avatar Display -->
                <div class="mb-6">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Current Profile Picture</h3>
                    <div class="flex items-center space-x-4">
                        <div>
                            @if (Auth::guard('admin')->user()->avatar)
                                <img src="{{ asset('storage/' . Auth::guard('admin')->user()->avatar) }}"
                                    alt="Profile Picture"
                                    style="width: 180px; height: 180px;" 
                                    class="rounded-full object-cover border" />
                            @else
                                <img src="{{ asset('images/default-avatar.png') }}"
                                    alt="Default Avatar"
                                    style="width: 180px; height: 180px;" 
                                    class="rounded-full object-cover border" />
                            @endif
                        </div>
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-400" style="font-style: italic;">(This is your current profile picture)</p>
                        </div>
                    </div>
                </div>

                <!-- Avatar Upload Form -->
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                    <form method="POST" action="{{ route('admin.profile.update.avatar') }}" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')

                        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Update Profile Picture</h3>
                        
                        <div class="space-y-4">
                            <div>
                                <x-input-label for="avatar" :value="__('Upload new image')" />
                                <input id="avatar" type="file" name="avatar" class="mt-1 block w-full text-sm text-gray-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-violet-50 file:text-violet-700  
                                    hover:file:bg-violet-100" />
                                <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
                            </div>

                            <div class="flex items-center gap-4">
                                <x-primary-button>{{ __('Save Changes') }}</x-primary-button>
                                @if (session('status') === 'profile-updated')
                                    <p class="text-sm text-green-600 dark:text-green-400">{{ __('Saved successfully.') }}</p>
                                @endif
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Other Sections -->
            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('admin.profile.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('admin.profile.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white dark:bg-gray-800 shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('admin.profile.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-admin-app-layout>