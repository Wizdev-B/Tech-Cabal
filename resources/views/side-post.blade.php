<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#2B1120] text-white">
   <form action="/side-posts" method="POST" enctype="multipart/form-data" class="max-w-2xl mx-auto p-8 space-y-6">
    @csrf
    <div>
        <label for="side_title" class="block text-sm font-medium mb-2">Title:</label>
        <input type="text" name="side_title" placeholder="Title" class="w-full px-3 py-2 bg-gray-800 border border-gray-300 rounded-md shadow-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#EC2913] focus:border-[#EC2913]">
    </div>
    <div>
        <label for="side_content" class="block text-sm font-medium mb-2">Content:</label>
        <textarea name="side_content" placeholder="Content" class="w-full px-3 py-2 bg-gray-800 border border-gray-300 rounded-md shadow-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#EC2913] focus:border-[#EC2913]"></textarea>
    </div>
    <div>
        <label for="side_image" class="block text-sm font-medium mb-2">Image:</label>
        <input type="file" name="side_image" accept="image/*" class="w-full px-3 py-2 bg-gray-800 border border-gray-300 rounded-md shadow-sm text-white focus:outline-none focus:ring-2 focus:ring-[#EC2913] focus:border-[#EC2913]">
    </div>

    <div>
        <label for="side_category_id" class="block text-sm font-medium mb-2">Category ID:</label>
        <input type="text" name="side_category_id" placeholder="Category ID" class="w-full px-3 py-2 bg-gray-800 border border-gray-300 rounded-md shadow-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#EC2913] focus:border-[#EC2913]">
    </div>
    <div>
        <label for="side_author" class="block text-sm font-medium mb-2">Author:</label>
        <input type="text" name="side_author" placeholder="Author" class="w-full px-3 py-2 bg-gray-800 border border-gray-300 rounded-md shadow-sm text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-[#EC2913] focus:border-[#EC2913]">
    </div>
    <button type="submit" class="w-full bg-[#EC2913] hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md transition duration-300">Create Post</button>
   </form>

  
</body>
</html>