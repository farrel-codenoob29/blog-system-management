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
                    <h1 class="text-3xl font-bold text-gray-800">Edit Category</h1>
                </div>
                <!-- main page -->

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="space-y-6" action="/dashboard/categories/{{ $category->slug }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="block font-medium mb-1">Nama Kategori</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $category->name) }}"
                            class="w-full border rounded p-2">
                    </div>

                    <div class="mb-4">
                        <label for="slug" class="block font-medium mb-1">Slug</label>
                        <input type="text" name="slug" id="slug" value="{{ old('slug', $category->slug) }}"
                            class="w-full border rounded p-2" readonly>
                    </div>

                    <div class="mb-4">
                        <label for="color" class="block font-medium mb-1">Warna</label>
                        <select name="color" id="color" class="w-full border rounded p-2">
                            <option hidden disabled {{ old('color', $category->color) ? '' : 'selected' }}>Pilih Warna
                            </option>
                            @foreach ($colors as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('color', $category->color) == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-5">
                        <div>
                            <a href="{{ route('categories.index') }}"
                                class="inline-flex bg-gray-200 text-gray-800 px-4 py-2 rounded hover:bg-gray-300 transition text-center">
                                ← Kembali ke Tabel Post
                            </a>
                        </div>
                        <div>
                            <button type="submit"
                                class="flex justify-center rounded-md bg-indigo-600 px-3 py-1.5 text-sm/6 font-semibold text-white shadow-xs hover:bg-indigo-500 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">
                                Edit Kategori
                            </button>
                        </div>
                    </div>
                </form>
            </main>
        </div>
    </div>
    <script>
        const name = document.querySelector('#name');
        const slug = document.querySelector('#slug');

        name.addEventListener('change', function() {
            fetch('/dashboard/categories/checkSlug?name=' + name.value)
                .then(response => response.json())
                .then(data => slug.value = data.slug)
        });
    </script>

</body>


</html>
