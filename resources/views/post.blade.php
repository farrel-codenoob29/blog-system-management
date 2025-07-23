<x-Layout>
    <x-slot:title>{{ $title }}</x-slot>

    <main class="pt-8 pb-16 lg:pt-16 lg:pb-24 bg-white dark:bg-gray-900 antialiased">
        <div class="flex justify-between px-4 mx-auto max-w-screen-xl ">
            <article
                class="mx-auto w-full max-w-4xl format format-sm sm:format-base lg:format-lg format-blue dark:format-invert">
                <header class="mb-4 lg:mb-6 not-format">
                    <div class="mb-6">
                        <a href="/posts" class="font-medium text-xs text-blue-600 hover:underline">&laquo; Back to all
                            posts
                        </a>
                    </div>
                    <div class="w-full h-[400px] overflow-hidden rounded-lg mb-6 bg-gray-100">
                        @if ($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->category->name }}"
                                class="w-full h-full object-cover">
                        @else
                            <img src="https://source.unsplash.com/1200x400?{{ $post->category->name }}"
                                alt="{{ $post->category->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>

                    <address class="flex items-center my-6 not-italic">
                        <div class="inline-flex items-center mr-3 text-sm text-gray-900 dark:text-white">
                            <img class="mr-4 w-16 h-16 rounded-full"
                                src="https://flowbite.com/docs/images/people/profile-picture-2.jpg"
                                alt="{{ $post->author->name }}">
                            <div>
                                <a href="/posts?author={{ $post->author->username }}" rel="author"
                                    class="text-xl font-bold text-gray-900 dark:text-white">{{ $post->author->name }}</a>
                                <p class="text-base text-gray-500 dark:text-gray-400 mb-1">
                                    {{ $post->created_at->diffForHumans() }}</p>
                                <div class="flex justify-between items-center mb-5 text-gray-500">
                                    <a href="/posts?categories={{ $post->category->slug }}">
                                        <span
                                            class="bg-{{ $post->category->color }}-500 text-white text-xs font-medium inline-flex items-center px-2.5 py-0.5 rounded dark:bg-primary-200 dark:text-primary-800">
                                            {{ $post->category->name }}
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </address>
                    <h1
                        class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">
                        {{ $post->title }}</h1>
                </header>
                <p class="break-words">{{ html_entity_decode(strip_tags($post->body)) }}</p>
            </article>
        </div>
    </main>
</x-Layout>
