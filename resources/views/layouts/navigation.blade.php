<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <!-- LEFT -->
            <div class="flex items-center gap-8">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                        <img src="{{ asset('images/My-Hero-Academia-Logo.png') }}"
                             alt="Logo"
                             class="h-10 w-auto">

                        <span class="hidden sm:block text-xl font-bold text-gray-800 tracking-wide">
                            Hero Academia 
                        </span>
                    </a>
                </div>

                <!-- NAV LINKS -->
                <div class="hidden sm:flex items-center gap-6">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">
                        Students
                    </x-nav-link>

                    <x-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">
                        Classes
                    </x-nav-link>

                    <x-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*')">
                        Courses
                    </x-nav-link>
                </div>
            </div>

            <!-- USER -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-medium text-gray-700 bg-gray-100 hover:bg-gray-200 hover:text-gray-900 transition">
                            <div>{{ Auth::user()->name }}</div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- MOBILE BUTTON -->
            <div class="flex items-center sm:hidden">
                <button @click="open = ! open"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-600 hover:bg-gray-100 hover:text-gray-900 transition">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- MOBILE MENU -->
    <div :class="{ 'block': open, 'hidden': ! open }" class="hidden sm:hidden border-t border-gray-200 bg-white">
        <div class="px-4 py-4 flex items-center gap-3 border-b border-gray-100">
            <img src="{{ asset('images/My-Hero-Academia-Logo.png') }}"
                 alt="Logo"
                 class="h-8 w-auto">

            <span class="text-base font-bold text-gray-800">
            Hero Academia
            </span>
        </div>

        <div class="py-2">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('students.index')" :active="request()->routeIs('students.*')">
                Students
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('classes.index')" :active="request()->routeIs('classes.*')">
                Classes
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('courses.index')" :active="request()->routeIs('courses.*')">
                Courses
            </x-responsive-nav-link>
        </div>
    </div>
</nav>
