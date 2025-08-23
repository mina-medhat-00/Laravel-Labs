<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Create Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-2xl font-bold mb-4">Create Post</h1>

            <form action="{{ route('posts.store') }}" method="POST" class="bg-white p-6 rounded shadow-md" enctype="multipart/form-data">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700">Title</label>
                    <input type="text" name="title" class="border border-gray-300 p-2 w-full rounded" value="{{old('title')}}">
                    @error('title')
                    <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Content</label>
                    <textarea name="content" class="border border-gray-300 p-2 w-full rounded" rows="5" value="{{old('content')}}"></textarea>
                    @error('content')
                    <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="block text-gray-700">Image</label>
                    <input type="file" name="image" class="border border-gray-300 p-2 w-full rounded" rows="5" value="{{old('content')}}"></input>
                    @error('image')
                    <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="user_id">Select User</label>
                    <select name="user_id" id="user_id" class="form-control">
                        <option value="">-- Select User --</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Save</button>
            </form>
        </div>
    </div>
</x-app-layout>