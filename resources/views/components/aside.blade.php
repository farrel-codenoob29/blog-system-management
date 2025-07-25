<aside
    class="fixed z-50 inset-y-0 right-0 w-64 bg-white shadow-lg transform transition-transform duration-300 md:relative md:translate-x-0 md:block"
    :class="{ 'translate-x-full': !sidebarOpen }">
    <div class="p-6 bg-gray-800 border-b border-gray-200 flex items-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9.75 3.5h4.5M3.75 7.5h16.5m-15 4.5h13.5m-12 4.5h10.5M6 20h12" />
        </svg>
        <h2 class="text-2xl font-bold text-white">Dashboard</h2>
    </div>
    <nav class="p-4 space-y-2">
        <ul>
            <li>
                <!-- HOME -->
                <a href="/dashboard"
                    class="flex items-center gap-2 p-2 rounded
                {{ Request::is('dashboard') ? 'bg-gray-200 font-semibold text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0h6" />
                    </svg>
                    <span>Home</span>
                </a>
            </li>
            <li>
                <!-- MY POSTS -->
                <a href="/dashboard/posts"
                    class="flex items-center gap-2 p-2 rounded
                {{ Request::is('dashboard/posts*') ? 'bg-gray-200 font-semibold text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 13V5a2 2 0 00-2-2H6a2 2 0 00-2 2v8M4 17h16M4 21h16" />
                    </svg>
                    <span>My Posts</span>
                </a>
            </li>
        </ul>

        @role('admin')
            <hr class="bg-gray-600">
            <h6 class="flex justify-between items-center px-3 mt-4 mb-1 text-gray-500">
                <span>ADMINISTRATOR</span>
            </h6>
            <ul>
                <li>
                    <a href="/dashboard/categories"
                        class="flex items-center gap-2 p-2 rounded
                        {{ Request::is('dashboard/categories*') ? 'bg-gray-200 font-semibold text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">

                        <!-- Icon tag/category -->
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h10M7 11h10M7 15h6M5 5v14a2 2 0 002 2h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2z" />
                        </svg>

                        <span>Categories</span>
                    </a>
                </li>
            </ul>
        @endrole

        <!-- LOGOUT -->
        <form action="/logout" method="POST">
            @csrf
            <button type="submit" onclick="return confirm('yakin mau Logout?')"
                class="w-full flex items-center gap-2 text-red-600 text-left rounded-md px-3 py-2 text-base font-medium hover:bg-red-100 hover:text-red-700 transition-colors duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10V5" />
                </svg>
                Log Out
            </button>
        </form>
    </nav>
</aside>
