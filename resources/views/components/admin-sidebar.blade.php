<div class="h-full overflow-y-auto">
    <div class="p-6">
        <!-- Logo/Brand Section -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-white">🎓 SIS UNIVERSITY</h2>
        </div>

        <!-- Dashboard Section -->
        <div class="mb-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center p-2 text-white hover:bg-gray-700 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                <i class="fa-solid fa-tachometer-alt mr-2"></i> Dashboard
            </a>
        </div>

        <!-- Academic Management Section -->
        <div class="mb-6">
            <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Academic Management</h4>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.students.index') }}" class="flex items-center p-2 text-white hover:bg-gray-700 rounded-lg {{ request()->routeIs('admin.students.*') ? 'bg-gray-700' : '' }}">
                        <i class="fa-solid fa-user-graduate mr-2"></i> Students
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.enroll.index') }}" class="flex items-center p-2 text-white hover:bg-gray-700 rounded-lg {{ request()->routeIs('admin.enroll.*') ? 'bg-gray-700' : '' }}">
                        <i class="fa-solid fa-book mr-2"></i> Enrollments
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.subjects.index') }}" class="flex items-center p-2 text-white hover:bg-gray-700 rounded-lg {{ request()->routeIs('admin.subjects.*') ? 'bg-gray-700' : '' }}">
                        <i class="fa-solid fa-chalkboard-teacher mr-2"></i> Subjects
                    </a>
                </li>
            </ul>
        </div>

        <!-- Faculty Management Section -->
        <div class="mb-6">
            <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Faculty Management</h4>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.loads.index') }}" class="flex items-center p-2 text-white hover:bg-gray-700 rounded-lg {{ request()->routeIs('admin.loads.*') ? 'bg-gray-700' : '' }}">
                        <i class="fa-solid fa-laptop mr-2"></i> Loads
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.instructors.index') }}" class="flex items-center p-2 text-white hover:bg-gray-700 rounded-lg {{ request()->routeIs('admin.instructors.*') ? 'bg-gray-700' : '' }}">
                        <i class="fa-solid fa-users mr-2"></i> Instructors
                    </a>
                </li>
            </ul>
        </div>

        <!-- System Section -->
        <div>
            <h4 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">System</h4>
            <ul class="space-y-2">
                <li>
                    <span class="flex items-center p-2 text-gray-400 cursor-default">
                        <i class="fa-solid fa-clock-rotate-left mr-2"></i> History
                    </span>
                </li>
                <li>
                    <a href="{{ route('admin.profile.edit') }}" class="flex items-center p-2 text-white hover:bg-gray-700 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'bg-gray-700' : '' }}">
                        <i class="fa-solid fa-user-cog mr-2"></i> Profile
                    </a>
                </li>
            </ul>
        </div>
    </div>
</div>