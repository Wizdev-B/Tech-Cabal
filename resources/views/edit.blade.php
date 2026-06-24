<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Post - ZP Articles</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #202442; }
        .sidebar-active { background-color: #F6A5AF; color: #202442 !important; font-weight: 600; }
        .main-card { border-radius: 3rem; }
        .input-focus:focus { border-color: #F7D060; ring-color: #F7D060; }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8 flex justify-center items-center">

    <div class="w-full max-w-[1440px] flex gap-4 lg:gap-10">
        
        <!-- SIDEBAR (Consistent with Admin) -->
        <aside class="w-64 hidden lg:flex flex-col gap-10 py-6">
            <div class="flex items-center gap-3 px-4">
                <div class="w-12 h-12 bg-[#F7D060] rounded-2xl flex items-center justify-center shadow-lg">
                    <span class="text-[#202442] font-bold text-2xl">Z</span>
                </div>
                <div>
                    <h1 class="text-white font-bold text-xl tracking-tight">ZP</h1>
                    <p class="text-gray-400 text-sm leading-none">articles</p>
                </div>
            </div>

            <nav class="flex flex-col gap-2">
                <a href="/admin" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-th-large text-lg"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="sidebar-active flex items-center gap-4 px-5 py-3 rounded-2xl transition-all">
                    <i class="fas fa-edit text-lg"></i>
                    <span>Edit Post</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-chart-line text-lg"></i>
                    <span>Analytics</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-envelope text-lg"></i>
                    <span>Inbox</span>
                </a>
            </nav>

            <div class="mt-auto px-6">
                <p class="text-gray-600 text-sm font-medium">Verison 1.0.1</p>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 bg-white main-card shadow-2xl p-6 lg:p-12 flex flex-col gap-10 overflow-hidden">
            
            <header class="flex justify-between items-center border-b pb-8">
                <div>
                    <h2 class="text-[#202442] text-4xl font-bold">Edit Post</h2>
                    <p class="text-gray-400 font-medium mt-1">Refine your content for the readers</p>
                </div>
                <a href="/admin" class="text-gray-500 hover:text-[#202442] transition-colors flex items-center gap-2 font-semibold">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </header>

            <!-- EDIT FORM -->
            <form action="/edit/{{$blog->id}}" method="POST" enctype='multipart/form-data' class="flex flex-col gap-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Title Input -->
                    <div class="flex flex-col gap-2">
                        <label for="title" class="text-[#202442] font-bold text-lg">Title</label>
                        <input type="text" name="title" value="{{$blog->title}}" 
                               class="w-full bg-gray-50 border border-gray-200 rounded-2xl py-4 px-6 focus:outline-none focus:ring-2 focus:ring-[#F7D060] focus:border-[#F7D060] transition-all text-gray-700 font-medium"
                               placeholder="Enter post title">
                    </div>

                    <!-- Category Select -->
                    <div class="flex flex-col gap-2">
                        <label for="category_id" class="text-[#202442] font-bold text-lg">Category</label>
                        <div class="relative">
                            <select name="category_id" class="w-full bg-gray-50 border border-gray-200 rounded-2xl py-4 px-6 focus:outline-none focus:ring-2 focus:ring-[#F7D060] focus:border-[#F7D060] transition-all text-gray-700 font-medium appearance-none cursor-pointer">
                                <option value="" disabled>Choose a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $blog->category_id == $category->id ? 'selected' : '' }}>
                                        {{$category->name}}
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                <i class="fas fa-chevron-down"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Body Content -->
                <div class="flex flex-col gap-2">
                    <label for="content" class="text-[#202442] font-bold text-lg">Content</label>
                    <textarea name="content" rows="8" 
                              class="w-full bg-gray-50 border border-gray-200 rounded-3xl py-4 px-6 focus:outline-none focus:ring-2 focus:ring-[#F7D060] focus:border-[#F7D060] transition-all text-gray-700 font-medium leading-relaxed"
                              placeholder="Write your article here...">{{$blog->content}}</textarea>
                </div>

                <!-- File Upload Section -->
                <div class="flex flex-col gap-2">
                    <label for="image_url" class="text-[#202442] font-bold text-lg">Cover Image</label>
                    <div class="flex items-center gap-6 p-6 bg-gray-50 border-2 border-dashed border-gray-200 rounded-3xl group hover:border-[#F7D060] transition-all">
                        <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center text-gray-300 group-hover:text-[#F7D060] transition-all overflow-hidden">
                            @if($blog->image)
                                <img src="{{ $blog->image }}" class="w-full h-full object-cover" alt="Current Image">
                            @else
                                <i class="fas fa-image text-3xl"></i>
                            @endif
                        </div>
                        <div class="flex flex-col gap-1">
                            <input type="file" name="image_url" accept='image/*' class="text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#F7D060] file:text-[#202442] hover:file:bg-[#eec64d] cursor-pointer">
                            <p class="text-xs text-gray-400">Current file: {{ basename($blog->image) ?: 'No image uploaded' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Action Button -->
                <div class="flex justify-end mt-4">
                    <button type="submit" class="bg-[#F7D060] text-[#202442] px-12 py-4 rounded-2xl font-bold text-lg hover:scale-105 hover:shadow-xl transition-all flex items-center gap-3">
                        <i class="fas fa-check"></i>
                        Update Post
                    </button>
                </div>

            </form>

        </main>

    </div>

</body>
</html>