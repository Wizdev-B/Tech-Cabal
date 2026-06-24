<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black min-h-screen flex items-center justify-center">
    <div class="bg-gray-900 p-8 rounded-lg shadow-2xl w-full max-w-2xl border border-cyan-500 animate-fade-in">
        <h1 class="text-3xl font-bold text-cyan-400 mb-6 text-center animate-pulse">Create New Post</h1>
        <form action="/posts" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="animate-fade-in delay-100">
                <label for="title" class="block text-sm font-medium text-cyan-300 mb-2">Title:</label>
                <input type="text" name="title" placeholder="Title" class="w-full px-3 py-2 bg-gray-800 border border-cyan-500 rounded-md shadow-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition duration-300 hover:border-cyan-300">
            </div>
            <div class="animate-fade-in delay-200">
                <label for="content" class="block text-sm font-medium text-cyan-300 mb-2">Content:</label>
                <textarea name="content" placeholder="Content" rows="4" class="w-full px-3 pt-2 pb-20 bg-gray-800 border border-cyan-500 rounded-md shadow-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition duration-300 hover:border-cyan-300"></textarea>
            </div>
            <div class="animate-fade-in delay-300">
                <label for="image" class="block text-sm font-medium text-cyan-300 mb-2">Image:</label>
                <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 bg-gray-800 border border-cyan-500 rounded-md shadow-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition duration-300 hover:border-cyan-300">
            </div>
            <div class="animate-fade-in delay-400">
                <label for="category_id" class="block text-sm font-medium text-cyan-300 mb-2">Category:</label>
                <select name="category_id" class="w-full px-3 py-2 bg-gray-800 border border-cyan-500 rounded-md shadow-sm text-white focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition duration-300 hover:border-cyan-300">
                    <option value="" disabled selected class="bg-gray-800 text-white">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" class="bg-gray-800 text-white">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="animate-fade-in delay-500">
                <label for="author" class="block text-sm font-medium text-cyan-300 mb-2">Author:</label>
                <input type="text" name="author" placeholder="Author" class="w-full px-3 py-2 bg-gray-800 border border-cyan-500 rounded-md shadow-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 transition duration-300 hover:border-cyan-300">
            </div>
            <div class="text-center animate-fade-in delay-600">
                <button type="submit" class="bg-cyan-600 hover:bg-cyan-500 text-black font-bold py-2 px-4 rounded-md focus:outline-none focus:ring-2 focus:ring-cyan-400 focus:ring-offset-2 transition duration-300 hover:scale-105 neon-glow">Create Post</button>
            </div>
        </form>
    </div>
</body>
</html>