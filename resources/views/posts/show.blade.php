<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('View Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-2xl mx-auto mt-8">
                <h1 class="text-xl font-bold">{{ $post->title }}</h1>
                <div class="mb-2">
                    @if($post->image_url)
                    <img src="{{ $post->image_url }}"
                        alt="Post image"
                        class="w-full h-auto rounded-lg">
                    @endif
                </div>
                <p class="mb-2">{{ $post->content }}</p>
                <p class="mb-6">By {{ $post->user->name }}</p>
                <p class="mb-6">Created at {{ $post->created_at }}</p>
                @foreach($post->comments as $comment)
                <div class="bg-gray-100 p-4 mb-4">
                    <p>{{ $comment->user->name }}</p>
                    <p>{{ $comment->body }}</p>
                </div>
                @endforeach
                <form action="{{ route('posts.destroy', $post) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded" onclick="return confirm('Move this post to trash?')">
                        Move to Trash
                    </button>
                </form>
            </div>

            <div class="max-w-2xl mx-auto mt-8">
                <form action="{{route('comments.store', $post->id)}}" method="POST">
                    @csrf
                    <input type="text" name="body" placeholder="Add a comment...">
                    <div class="form-group">
                        <label for="user_id">Select User</label>
                        <select name="user_id" id="user_id" class="form-control" required>
                            <option value="">-- Select User --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>