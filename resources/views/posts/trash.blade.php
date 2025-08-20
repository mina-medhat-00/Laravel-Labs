@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Trashed Posts</h1>
    <table class="table">
        <thead>
            <tr>
                <th>Title</th>
                <th>Deleted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td>{{ $post->title }}</td>
                <td>{{ $post->deleted_at->format('Y-m-d H:i') }}</td>
                <td>
                    <form action="{{ route('posts.restore', $post->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success">Restore</button>
                    </form>
                    <form action="{{ route('posts.forceDelete', $post->id) }}" method="POST" style="display:inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete Permanently</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection