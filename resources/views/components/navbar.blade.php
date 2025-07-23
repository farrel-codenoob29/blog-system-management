<nav class="bg-gray-800" x-data="{ isOpen: false, userMenuOpen: false }">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between">
            <!-- Logo + Menu (kiri) -->
            <div class="flex items-center">
                <a href="/">
                    <img class="h-8 w-8" src="/img/fd.jpg" alt="Your Logo" />
                </a>
                <!-- Desktop Nav -->
                <div class="hidden md:block ml-6">
                    <div class="flex space-x-4">
                        <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
                        <x-nav-link href="/posts" :active="request()->is('posts')">Blog</x-nav-link>
                        <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
                        <x-nav-link href="/kontak" :active="request()->is('kontak')">Kontak</x-nav-link>
                    </div>
                </div>
            </div>

            <!-- Right Section (user + hamburger) -->
            <div class="flex items-center space-x-4">
                <!-- Desktop User Menu -->
                <div class="hidden md:flex items-center">
                    @auth
                        <div class="relative">
                            <div class="flex items-center space-x-2">
                                <h1 class="text-white text-sm">Welcome Back, {{ auth()->user()->username }}</h1>
                                <button @click="userMenuOpen = !userMenuOpen"
                                    class="relative rounded-full bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-white">
                                    <img class="h-8 w-8 rounded-full" src="/img/depault.png" alt="profile" />
                                </button>
                            </div>

                            <!-- Dropdown -->
                            <div x-show="userMenuOpen" @click.away="userMenuOpen = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg ring-1 ring-black/5 z-50 py-1">
                                <a href="/dashboard"
                                    class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <svg class="w-4 h-4 mr-2 text-gray-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 3h7v7H3V3zm0 11h7v7H3v-7zm11-11h7v7h-7V3zm0 11h7v7h-7v-7z" />
                                    </svg>
                                    Dashboard
                                </a>
                                <form action="/logout" method="POST">
                                    @csrf
                                    <button type="submit" onclick="return confirm('yakin mau Logout?')" class="flex items-center w-full text-red-600 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <svg class="w-4 h-4 mr-2 text-red-500" fill="none" stroke="currentColor"
                                            stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-8V7m0 0a9 9 0 100 10" />
                                        </svg>
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <x-nav-link href="/login" :active="request()->is('login')">Login</x-nav-link>
                    @endauth
                </div>

                <!-- Hamburger Menu (Mobile) -->
                <div class="md:hidden">
                    <button @click="isOpen = !isOpen"
                        class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-white hover:bg-gray-700 focus:ring-2 focus:ring-white focus:ring-offset-2 focus:ring-offset-gray-800">
                        <span class="sr-only">Open menu</span>
                        <svg x-show="!isOpen" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="isOpen" class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.5"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div x-show="isOpen" class="md:hidden" id="mobile-menu">
        <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
            <x-nav-link href="/" :active="request()->is('/')">Home</x-nav-link>
            <x-nav-link href="/posts" :active="request()->is('posts')">Blog</x-nav-link>
            <x-nav-link href="/about" :active="request()->is('about')">About</x-nav-link>
            <x-nav-link href="/kontak" :active="request()->is('kontak')">Kontak</x-nav-link>
        </div>

        @auth
            <div class="border-t border-gray-700 pt-4 pb-3">
                <div class="flex items-center px-5">
                    <div class="shrink-0">
                        <img class="h-10 w-10 rounded-full" src="/img/depault.png" alt="Profile" />
                    </div>
                    <div class="ml-3">
                        <div class="text-base font-medium text-white">{{ auth()->user()->username }}</div>
                        <div class="text-sm font-medium text-gray-400">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                <div class="mt-3 space-y-1 px-2">
                    <a href="#" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white">Your Profile</a>
                    <a href="/dashboard" class="block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white">Dashboard</a>
                    <form action="/logout" method="POST">
                        @csrf
                        <button type="submit"
                            class="w-full text-left block rounded-md px-3 py-2 text-base font-medium text-gray-400 hover:bg-gray-700 hover:text-white">Log Out</button>
                    </form>
                </div>
            </div>
        @endauth
    </div>
</nav>
