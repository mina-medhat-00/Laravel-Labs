<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Trash') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="container">
                <h1>Trashed Posts</h1>
                <div class="overflow-x-auto bg-white shadow-md rounded-lg">
                    <table class="w-full border border-gray-200">
                        <thead class="bg-gray-100">
                            <tr>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Title</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Deleted At</th>
                                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-200">
                            @forelse($posts as $post)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 text-gray-800">{{ $post->title }}</td>
                                <td class="px-6 py-4 text-gray-500">{{ $post->deleted_at->format('Y-m-d H:i') }}</td>
                                <td class="px-6 py-4 flex space-x-2">
                                    <form action="{{ route('posts.restore', $post->id) }}" method="POST"
                                        onsubmit="return confirm('Restore this post?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1 bg-green-100 hover:bg-green-200 text-green-700 rounded transition">
                                            Restore
                                        </button>
                                    </form>

                                    <form action="{{ route('posts.forceDelete', $post->id) }}" method="POST"
                                        onsubmit="return confirm('Permanently delete this post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="px-3 py-1 bg-red-100 hover:bg-red-200 text-red-700 rounded transition">
                                            Delete Permanently
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="px-6 py-4 text-center text-gray-500">
                                    No trashed posts found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>