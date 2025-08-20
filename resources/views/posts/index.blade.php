<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Posts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-6">All Posts</h1>

            <div class="flex justify-between items-center">
                <a href="{{ route('posts.create') }}"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow-md transition">
                    Create New Post
                </a>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                <div class="bg-white rounded-xl shadow-md p-6 flex flex-col justify-between hover:shadow-lg transition">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">{{ $post->title }}</h2>
                        <p class="mt-2 text-gray-600 line-clamp-3">{{ $post->content }}</p>
                        <p class="mt-2 text-sm text-gray-400">📅 {{ $post->created_at }}</p>
                    </div>
                    <div class="mt-4 flex space-x-2">
                        <a href="{{ route('posts.show', $post->id) }}"
                            class="px-3 py-1 rounded text-sm bg-gray-100 hover:bg-gray-200 transition">View</a>
                        <a href="{{ route('posts.edit', $post->id) }}"
                            class="px-3 py-1 rounded text-sm bg-yellow-100 hover:bg-yellow-200 transition">Edit</a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST"
                            onsubmit="return confirm('Delete this post?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="px-3 py-1 rounded text-sm bg-red-100 hover:bg-red-200 text-red-600 transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>

            <div>
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>