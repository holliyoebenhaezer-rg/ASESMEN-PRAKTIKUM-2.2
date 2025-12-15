<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- Logo -->
            <div class="flex items-center">
                <a href="/" class="font-bold text-xl text-gray-800">
                    JobFinder
                </a>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden sm:flex sm:items-center space-x-6">

                <!-- Semua orang -->
                <x-nav-link href="/" :active="request()->is('/')">
                    Lowongan
                </x-nav-link>

                @auth
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    @if (Auth::user()->role === 'admin')
                        <x-nav-link :href="route('jobs.create')" :active="request()->routeIs('jobs.create')">
                            + Tambah Lowongan
                        </x-nav-link>

                        <x-nav-link :href="route('lamaran.index')" :active="request()->routeIs('lamaran.index')">
                            Data Lamaran
                        </x-nav-link>
                    @endif
                @endauth

                @guest
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">
                        Register
                    </a>
                @endguest

                @auth
                    <!-- User Dropdown -->
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 text-sm text-gray-600 hover:text-gray-800">
                                {{ Auth::user()->name }}
                                <svg class="ml-1 h-4 w-4" fill="none" stroke="currentColor"
                                     viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">
                                Profile
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link href="{{ route('logout') }}"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth

            </div>

            <!-- Mobile Hamburger -->
            <div class="sm:hidden flex items-center">
                <button @click="open = !open"
                        class="p-2 rounded-md text-gray-400 hover:bg-gray-100">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': !open}"
                              class="inline-flex" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': !open, 'inline-flex': open}"
                              class="hidden" stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="open" class="sm:hidden px-4 pb-4 space-y-2">

        <x-responsive-nav-link href="/">
            Lowongan
        </x-responsive-nav-link>

        @auth
            <x-responsive-nav-link :href="route('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            @if (Auth::user()->role === 'admin')
                <x-responsive-nav-link :href="route('jobs.create')">
                    + Tambah Lowongan
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('lamaran.index')">
                    Data Lamaran
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('profile.edit')">
                Profile
            </x-responsive-nav-link>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-responsive-nav-link href="{{ route('logout') }}"
                    onclick="event.preventDefault(); this.closest('form').submit();">
                    Logout
                </x-responsive-nav-link>
            </form>
        @endauth

        @guest
            <x-responsive-nav-link href="{{ route('login') }}">
                Login
            </x-responsive-nav-link>

            <x-responsive-nav-link href="{{ route('register') }}">
                Register
            </x-responsive-nav-link>
        @endguest
    </div>
</nav>
