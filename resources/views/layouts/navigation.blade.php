<nav x-data="{ open: false }" class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Left -->
            <div class="flex items-center gap-10">

                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="flex items-center gap-1">
                    <span class="text-xl font-bold text-indigo-600">Quiz</span>
                    <span class="text-xl font-semibold text-gray-800">App</span>
                </a>

                <!-- Desktop Navigation -->
                <div class="hidden sm:flex items-center gap-6">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('categories.*')">
                        Categories
                    </x-nav-link>

                    <x-nav-link :href="route('admin.tests.index')" :active="request()->routeIs('admin.tests.*')">
                        Tests
                    </x-nav-link>

                    <x-nav-link :href="route('admin.assign-tests.create')" :active="request()->routeIs('assign-tests.*')">
                        Assign Tests
                    </x-nav-link>

                </div>
            </div>

            <!-- Right -->
            <div class="hidden sm:flex items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-800">
                            {{ Auth::user()->name }}
                            <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                    clip-rule="evenodd" />
                            </svg>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link
                                :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile button -->
            <div class="flex items-center sm:hidden">
                <button @click="open = !open" class="p-2 text-gray-600">
                    ☰
                </button>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden border-t border-gray-200">
        <div class="px-4 py-4 space-y-2">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('admin.categories.index')" :active="request()->routeIs('categories.*')">
                Categories
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('admin.tests.index')" :active="request()->routeIs('admin.tests.*')">
                Tests
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('admin.assign-tests.create')" :active="request()->routeIs('assign-tests.*')">
                Assign Tests
            </x-responsive-nav-link>

        </div>
    </div>
</nav>
