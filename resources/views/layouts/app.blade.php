<!DOCTYPE html>
<html>

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css">
    <title>Laravel Lab</title>
</head>

<body class="flex flex-col min-h-screen">
    <nav class="bg-blue-600 p-4 text-white">
        <a href="{{ url('/') }}" class="mr-4">Home</a>
        <a href="{{ route('posts.index') }}" class="mr-4">Posts</a>
        <a href="{{ route('posts.trash') }}" class="mr-4">Trashed Posts</a>
        <a href="{{ route('users.index') }}" class="mr-4">Users</a>
    </nav>

    <main class="flex-grow p-4">
        @yield('content')
    </main>

    <footer class="bg-blue-600 text-white text-center py-4">
        <p>2025 Blog Posts App</p>
    </footer>
</body>

</html>