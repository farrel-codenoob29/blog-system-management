<div class="flex gap-2">
    <a href="{{ url('/dashboard/posts/' . $post->slug) }}"
        class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition text-center">Show</a>

    <a href="{{ url('/dashboard/posts/' . $post->slug . '/edit') }}"
        class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600 transition text-center">Edit</a>

    <form action="{{ url('/dashboard/posts/' . $post->slug) }}" method="POST"
        onsubmit="return confirm('yakin mau hapus artikel ini?')">
        @csrf
        @method('DELETE')
        <button class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition text-center">Delete</button>
    </form>
</div>
