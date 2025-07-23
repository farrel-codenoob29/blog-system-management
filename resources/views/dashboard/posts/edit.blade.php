<!DOCTYPE html>
<html lang="en" x-data="{ sidebarOpen: false, searchQuery: '' }" x-cloak>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    </style>
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        trix-toolbar [data-trix-button-group="file-tools"] {
            display: none;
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
                    <h1 class="text-3xl font-bold text-gray-800">Edit Post</h1>
                </div>
                <!-- main page -->

                <form class="space-y-6" action="/dashboard/posts/{{ $post->slug }}" method="POST"
                    enctype="multipart/form-data">
                    @method('put')
                    @csrf
                    <div>
                        <label for="title" class="block text-sm/6 font-medium text-gray-900">Title</label>
                        <div class="mt-2">
                            <input type="text" name="title" id="title" autofocus
                                value="{{ old('title', $post->title) }}"
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6" />
                        </div>
                        @error('title')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="slug" class="block text-sm/6 font-medium text-gray-900">Slug</label>
                        </div>
                        <div class="mt-2">
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}"
                                autocomplete="off" readonly
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 sm:text-sm/6 cursor-pointer" />
                        </div>
                        @error('slug')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between">
                            <label for="category" class="block text-sm/6 font-medium text-gray-900">Category</label>
                        </div>
                        <div class="mt-2">
                            <select name="category_id"
                                class="block w-full rounded-md bg-white px-3 py-1.5 text-base text-gray-900 outline-1 -outline-offset-1 outline-gray-300 placeholder:text-gray-400 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-600 sm:text-sm/6">
                                <option disabled selected hidden>Pilih Kategori</option>
                                @foreach ($categories as $category)
                                    @if (old('category_id', $post->category_id) == $category->id)
                                        <option value="{{ $category->id }}" selected>{{ $category->name }}</option>
                                    @else
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <div class="w-full max-w-md mt-4">
                            <label for="file_input" class="block text-sm/6 font-medium text-gray-900">
                                Upload Image
                            </label>
                            <input type="hidden" name="oldImage" value="{{ $post->image }}">
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" class="img-preview mb-3 w-40 h-auto rounded border border-gray-300 object-cover">
                            @else
                                <img class="img-preview mb-3 w-40 h-auto rounded border border-gray-300 object-cover hidden">
                            @endif
                            <input type="file" id="image" name="image" onchange="previewImage()"
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg bg-white focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        @error('image')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="block text-sm/6 font-medium text-gray-900 mt-2">
                            <label for="body">Body</label>
                            <input id="body" type="hidden" name="body" value="{{ old('body', $post->body) }}">
                            <trix-editor input="body"></trix-editor>
                        </div>
                        @error('body')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row gap-5">
                        <div>
                            <a href="{{ route('posts.index') }}"
                                class="inline-flex bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 transition text-center">
                                ← Kembali ke Tabel Post
                            </a>
                        </div>
                        <div>
                            <button type="submit"
                                class="flex justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                Edit Artikel
                            </button>
                        </div>

                    </div>
                </form </main>
        </div>
    </div>
    <script>
        const title = document.querySelector('#title');
        const slug = document.querySelector('#slug');

        title.addEventListener('change', function() {
            fetch('/dashboard/posts/checkSlug?title=' + title.value)
                .then(response => response.json())
                .then(data => slug.value = data.slug)
        });

        document.addEventListener("trix-file-accept", function(e) {
            e.preventDefault();
        });

        function previewImage() {
            const image = document.querySelector('#image');
            const imgPreview = document.querySelector('.img-preview');

            imgPreview.style.display = 'block';

            const oFReader = new FileReader();
            oFReader.readAsDataURL(image.files[0]);

            oFReader.onload = function(oFREvent) {
                imgPreview.src = oFREvent.target.result;
            }
        };
    </script>

</body>


</html>
