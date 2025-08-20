<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-4">Edit Post</h1>

            <form action="{{ route('posts.update', $post->id) }}" method="POST" class="bg-white p-6 rounded shadow-md">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-gray-700">Title</label>
                    <input type="text" name="title" value="{{ $post->title }}" class="border border-gray-300 p-2 w-full rounded">
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Content</label>
                    <textarea name="content" class="border border-gray-300 p-2 w-full rounded" rows="5">{{ $post->content }}</textarea>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>