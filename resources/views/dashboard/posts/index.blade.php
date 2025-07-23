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
                <div class="mb-6">
                    <h1 class="text-3xl font-bold text-gray-800">My Posts</h1>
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

                <a href="/dashboard/posts/create"
                    class="bg-blue-500 text-white px-4 py-2 mb-3 rounded hover:bg-blue-600 transition text-center">Buat
                    Artikel baru!</a>
                <div class="overflow-x-auto bg-white rounded shadow">
                    <table class="min-w-full table-auto">
                        <thead class="bg-gray-100 hidden md:table-header-group">
                            <tr class="text-left text-gray-600 uppercase text-sm leading-normal">
                                <th class="py-3 px-6">No</th>
                                <th class="py-3 px-6">Title</th>
                                <th class="py-3 px-6">Category</th>
                                <th class="py-3 px-6">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 text-sm">
                            @foreach ($posts as $post)
                                <tr class="border-b border-gray-200 hover:bg-gray-50 flex flex-col md:table-row">
                                    <td class="py-3 px-6 md:table-cell flex justify-between md:block">
                                        <span class="font-semibold md:hidden">No:</span>
                                        {{ $loop->iteration }}
                                    </td>
                                    <td class="py-3 px-6 md:table-cell flex justify-between md:block">
                                        <span class="font-semibold md:hidden">Title:</span>
                                        {{ $post->title }}
                                    </td>
                                    <td class="py-3 px-6 md:table-cell flex justify-between md:block">
                                        <span class="font-semibold md:hidden">Category:</span>
                                        {{ $post->category->name }}
                                    </td>
                                    <td class="py-3 px-6 md:table-cell flex justify-between md:block space-x-2">
                                        <span class="font-semibold md:hidden">Actions:</span>
                                        <div class="flex gap-2">
                                            {{-- Show --}}
                                            <a href="/dashboard/posts/{{ $post->slug }}"
                                                class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition text-center">Show</a>

                                            {{-- Edit --}}
                                            <a href="/dashboard/posts/{{ $post->slug }}/edit"
                                                class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition text-center">
                                                Edit
                                            </a>

                                            {{-- Delete --}}
                                            <form action="/dashboard/posts/{{ $post->slug }}" method="post">
                                                @method('delete')
                                                @csrf
                                                <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-center" onclick="return confirm('yakin mau hapus artikel ini?')">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </main>
        </div>
    </div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
    const closeBtn = document.querySelector('[data-dismiss-target="#alert-3"]');
    const alertBox = document.getElementById('alert-3');

    if (closeBtn && alertBox) {
      closeBtn.addEventListener('click', function () {
        alertBox.remove(); // Hapus alert dari DOM
      });
    }
  });
</script>

</body>


</html>
