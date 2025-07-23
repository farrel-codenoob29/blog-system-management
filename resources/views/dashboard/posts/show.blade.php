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

                <!-- main page -->

                <div class="max-w-3xl mx-auto mt-10 px-4">
                    <div class="bg-white shadow-md rounded-lg overflow-hidden border border-gray-200">
                        <div class="px-6 py-4">
                            <!-- Judul -->
                            <h2 class="text-2xl font-bold text-gray-800 mb-2">
                                <span class="text-indigo-600">{{ $post->title }}</span>
                            </h2>

                            <!-- Info Penulis dan Kategori -->
                            <div class="mb-4">
                                <p class="text-sm text-gray-500">Ditulis oleh <span
                                        class="text-gray-700 font-bold">{{ $post->author->name }}</span> |
                                    Berada di <span class="text-gray-700 font-bold">{{ $post->category->name }}</span>
                                </p>
                            </div>

                            <div class="w-full h-[300px] overflow-hidden rounded-lg mb-6 bg-gray-100">
                                @if ($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->category->name }}"
                                        class="w-full h-full object-cover">
                                @else
                                    <img src="https://source.unsplash.com/1200x400?{{ $post->category->name }}"
                                        alt="{{ $post->category->name }}" class="w-full h-full object-cover">
                                @endif
                            </div>

                            <hr class="my-4">

                            <!-- Konten -->
                            <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                                {{ html_entity_decode(strip_tags($post->body))   }}
                            </div>
                        </div>

                        <!-- Tombol Aksi -->
                        <div
                            class="px-6 py-4 bg-gray-50 flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 sm:gap-4">
                            <a href="{{ route('posts.index') }}"
                                class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 transition text-center">
                                ← Kembali ke Tabel Post
                            </a>

                            <div class="flex flex-col sm:flex-row gap-2">
                                <a href="/dashboard/posts/{{ $post->slug }}/edit"
                                    class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition text-center">
                                    Edit
                                </a>

                                <form action="/dashboard/posts/{{ $post->slug }}" method="post">
                                    @method('delete')
                                    @csrf
                                    <button
                                        class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-center"
                                        onclick="return confirm('yakin mau hapus artikel ini?')">Delete</button>
                                </form>

                            </div>
                        </div>
                    </div>
                </div>


            </main>
        </div>
    </div>

</body>

</html>
