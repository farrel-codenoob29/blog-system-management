<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false, searchQuery: '' }" x-cloak>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans">

    <div class="flex min-h-screen flex-col md:flex-row-reverse">
        <!-- Overlay (Mobile) -->
        <div class="fixed inset-0 z-40 bg-black bg-opacity-50 transition-opacity md:hidden" x-show="sidebarOpen"
            @click="sidebarOpen = false"></div>

        <!-- Sidebar -->
        <x-aside></x-aside>

        <div class="flex-1 flex flex-col md:mr-64">

            <!-- Topbar (Mobile) -->
            <header class="bg-white shadow-md px-4 py-4 flex justify-between items-center md:hidden">
                <h1 class="text-xl font-semibold">Dashboard</h1>
                <button @click="sidebarOpen = true" class="text-gray-600 text-2xl">☰</button>
            </header>

            <!-- Page content -->
            <main class="flex-1 p-6 overflow-auto">
                <div class="">
                    <h1 class="text-3xl font-bold text-gray-800">All Posts</h1>
                    <p>Manage semua post user (khusus admin)</p>
                </div>

                <div class="px-4 py-2 max-w-screen-xl lg:px-6">
                    <div class="max-w-screen-md sm:text-center">
                        <form>
                            @if (request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            @if (request('author'))
                                <input type="hidden" name="author" value="{{ request('author') }}">
                            @endif
                            <div class="items-center mb-3 space-y-4 max-w-screen-sm sm:flex sm:space-y-0">
                                <div class="relative w-full">
                                    <label for="search"
                                        class="hidden mb-2 text-sm font-medium text-gray-900">Search</label>
                                    <div class="flex absolute inset-y-0 left-0 items-center pl-3 pointer-events-none">
                                        <svg class="w-5 h-5 text-gray-500" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                                        </svg>

                                    </div>
                                    <input
                                        class="block p-3 pl-10 w-full text-sm text-gray-900 bg-gray-50 rounded-lg border border-gray-300 sm:rounded-none sm:rounded-l-lg focus:ring-primary-500 focus:border-primary-500"
                                        placeholder="Search for article" type="search" id="search" name="search"
                                        autocomplete="off">
                                </div>
                                <div>
                                    <button type="submit"
                                        class="py-3 px-5 w-full text-sm font-medium text-center text-white rounded-lg border cursor-pointer bg-blue-500 border-blue-500 sm:rounded-none sm:rounded-r-lg hover:bg-primary-800 hover:text-gray-900 focus:ring-4 focus:ring-primary-300 transition ease-in-out duration-300">Search</button>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>

                @if (session()->has('success'))
                    <div class="sm:mx-auto sm:w-full">
                        <div id="alert-3"
                            class="w-full mt-4 mb-2 flex items-center p-3 text-sm text-white rounded-md bg-green-600"
                            role="alert">
                            <svg class="shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M10 .5a9.5 9.5 0 1 0 9.5 9.5A9.51 9.51 0 0 0 10 .5ZM9.5 4a1.5 1.5 0 1 1 0 3 1.5 1.5 0 0 1 0-3ZM12 15H8a1 1 0 0 1 0-2h1v-3H8a1 1 0 0 1 0-2h2a1 1 0 0 1 1 1v4h1a1 1 0 0 1 0 2Z" />
                            </svg>
                            <span class="sr-only">Info</span>
                            <div class="ms-3 font-medium">
                                {{ session('success') }}
                            </div>
                            <button type="button"
                                class="ms-auto -mx-1.5 -my-1.5 bg-green-700 text-white rounded-md focus:ring-2 focus:ring-white p-1 hover:bg-green-800 inline-flex items-center justify-center h-6 w-6"
                                data-dismiss-target="#alert-3" aria-label="Close">
                                <span class="sr-only">Close</span>
                                <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 14 14">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @endif

                <!-- main page -->
                <div class="flex justify-end">
                    <div class="grid grid-cols-3 gap-6 w-fit">
                        @foreach ($posts as $post)
                            <div class="bg-white rounded-lg shadow-md overflow-hidden w-[350px] flex flex-col">
                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}"
                                        class="w-full h-48 object-cover">
                                @endif

                                <div class="p-4 flex flex-col justify-between h-full">
                                    <div>
                                        <h2 class="text-xl font-semibold mb-2">{{ $post->title }}</h2>
                                        <p class="text-gray-600 text-sm mb-1">Ditulis oleh:
                                            <span class="font-medium">{{ $post->author->name }}</span>
                                        </p>
                                        <p class="text-gray-600 text-sm mb-3">Kategori:
                                            <span class="font-medium">{{ $post->category->name }}</span>
                                        </p>
                                        <p class="text-gray-700 mb-4">
                                            {{ Str::limit(strip_tags($post->body), 100) }}
                                        </p>
                                    </div>

                                    <div class="flex justify-between">
                                        <a href="{{ route('posts.show', $post->slug) }}"
                                            class="text-blue-600 hover:underline">Show</a>

                                        <form action="{{ route('posts.destroy', $post->slug) }}" method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus post ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>



</body>


</html>
