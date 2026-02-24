<nav class="bg-white border-b border-gray-200" x-data="{ adminOpen: false }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Left: Brand + primary links --}}
            <div class="flex">
                <div class="shrink-0 flex items-center mr-2">
                    <a href="{{ route('cities.index') }}" class="font-semibold text-gray-800">
                        {{ config('app.name', 'Laravel') }}
                    </a>
                </div>

                <div class="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-6">

                    {{-- Cities link --}}
                    <a href="{{ route('cities.index') }}"
                       class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-700 hover:text-gray-900">
                        Cities
                    </a>

                    @auth
                    {{-- Dashboard --}}
                    <a href="{{ route('dashboard') }}"class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-700 hover:text-gray-900">Dashboard</a>

                    {{-- Admin Dropdown --}}
                    <div class="relative flex items-center" x-data="{ open: false }">
                        <div class="relative">
                            <button @click="open = !open" class="inline-flex items-center px-1 pt-1 text-sm font-medium text-gray-700 hover:text-gray-900">
                                Admin
                                <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <!-- DROPDOWN -->
                            <div x-show="open" @click.away="open = false" class="absolute left-0 mt-2 w-40 bg-white border border-gray-200 rounded shadow-lg z-50">
                                <a href="{{ route('admin.cities.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Cities</a>
                                <a href="{{ route('admin.counties.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Counties</a>
                            </div>
                        </div>
                    </div>                        
                    @endauth
                </div>
            </div>

            {{-- Right: Authentication area --}}
            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                @guest
                    <a href="{{ route('login') }}"
                       class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                        Login
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                            Register
                        </a>
                    @endif

                @else
                    <span class="text-sm text-gray-700 mr-4">
                        {{ auth()->user()->name }}
                    </span>

                    @if (Route::has('profile.edit'))
                        <a href="{{ route('profile.edit') }}"
                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 mr-2">
                            Profile
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="inline-flex items-center px-3 py-2 text-sm font-medium text-white
                                       bg-gray-800 hover:bg-gray-900 rounded ml-2">
                            Log Out
                        </button>
                    </form>
                @endguest
            </div>

        </div>
    </div>
</nav>