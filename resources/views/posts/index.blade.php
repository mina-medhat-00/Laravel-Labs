@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">All Posts</h1>
<div>
    <a href="{{ route('posts.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded m-3">Create new Post</a>
</div>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($posts as $post)
    <div class="bg-white rounded-lg shadow-md p-6 flex flex-col justify-between">
        <div>
            <h2 class="text-lg font-semibold text-gray-800">{{ $post->title }}</h2>
            <p class="mt-2 line-clamp-3">{{ $post->content }}</p>
            <p class="mt-2 line-clamp-3">{{ $post->created_at }}</p>
        </div>
        <div class="mt-4 flex space-x-2">
            <a href="{{ route('posts.show', $post->id) }}" class="px-3 py-1 rounded text-sm">View</a>
            <a href="{{ route('posts.edit', $post->id) }}" class="px-3 py-1 rounded text-sm">Edit</a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Delete this post?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-3 py-1 rounded text-sm">Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
{{ $posts->links() }}
@endsection