<!-- ElderGrove Header Navigation -->
<nav class="bg-white border-b border-surface sticky top-0 z-40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <!-- Logo & Branding -->
            <div class="flex items-center space-x-8">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-2">
                    <x-application-mark class="block h-8 w-auto" />
                    <span class="text-lg font-semibold text-text hidden md:inline">ElderGrove</span>
                </a>

                <!-- Primary Navigation Links -->
                <div class="hidden md:flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('dashboard') ? 'bg-surface text-text' : 'text-text/70 hover:bg-background' }} transition-colors">
                        Beranda
                    </a>
                          <a href="{{ route('books.index') }}"
                              class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('books*') ? 'bg-surface text-text' : 'text-text/70 hover:bg-background' }} transition-colors">
                        Koleksi
                    </a>
                    <a href="{{ route('admin.loans.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.loans*') ? 'bg-surface text-text' : 'text-text/70 hover:bg-background' }} transition-colors">
                        Peminjaman
                    </a>
                    <a href="{{ route('admin.users.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('admin.users*') ? 'bg-surface text-text' : 'text-text/70 hover:bg-background' }} transition-colors">
                        Peminjam
                    </a>
                </div>
            </div>

            <!-- Search Bar -->
            <div class="flex-1 max-w-md mx-4">
                <form action="{{ route('books.index') }}" method="GET" class="flex">
                    <input
                        type="search"
                        name="q"
                        placeholder="Telusuri Koleksi…"
                        value="{{ request('q') }}"
                        class="w-full px-3 py-2 text-sm rounded-md border border-surface focus:ring-2 focus:ring-accent focus:outline-none"
                    />
                </form>
            </div>

            <!-- Right Side: User & Admin -->
            <div class="flex items-center space-x-4">
                <!-- Chat Link -->
                <a href="{{ route('chat') }}"
                   class="text-sm text-text/70 hover:text-text transition-colors hidden sm:inline">
                    Chat
                </a>

                <!-- User Dropdown -->
                <div x-data="{ open: false }" @click.outside="open = false" class="relative">
                    <button
                        @click="open = !open"
                        class="flex items-center space-x-2 px-3 py-2 rounded-md hover:bg-background transition-colors"
                    >
                        @if (Laravel\Jetstream\Jetstream::managesProfilePhotos())
                            <img class="h-8 w-8 rounded-full object-cover" src="{{ Auth::user()->profile_photo_url }}" alt="{{ Auth::user()->name }}" />
                        @endif
                        <span class="text-sm text-text hidden sm:inline">{{ Auth::user()->name }}</span>
                        <svg x-show="!open" class="h-4 w-4 text-text/60" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                        </svg>
                        <svg x-show="open" class="h-4 w-4 text-text/60" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 15.75l7.5-7.5 7.5 7.5" />
                        </svg>
                    </button>

                    <!-- Dropdown Menu -->
                    <div
                        x-show="open"
                        x-transition
                        class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-surface origin-top-right"
                    >
                        <!-- User Info -->
                        <div class="px-4 py-3 border-b border-surface">
                            <p class="text-sm font-medium text-text">{{ Auth::user()->name }}</p>
                            <p class="text-xs text-text/60">{{ Auth::user()->email }}</p>
                        </div>

                        <!-- Admin Section -->
                        <a href="{{ route('admin.users.index') }}"
                           class="block px-4 py-2 text-sm text-text/80 hover:bg-background transition-colors">
                            Peminjam
                        </a>
                        <a href="{{ route('admin.loans.index') }}"
                           class="block px-4 py-2 text-sm text-text/80 hover:bg-background transition-colors">
                            Peminjaman
                        </a>

                        <!-- Profile -->
                        <a href="{{ route('profile.show') }}"
                           class="block px-4 py-2 text-sm text-text/80 hover:bg-background transition-colors">
                            Profil
                        </a>

                        <!-- Separator -->
                        <div class="border-t border-surface"></div>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}" class="block">
                            @csrf
                            <button
                                type="submit"
                                class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"
                            >
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Mobile Menu Button (future enhancement) -->
                <button class="md:hidden p-2 rounded-md text-text/70 hover:bg-background">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
</nav>
