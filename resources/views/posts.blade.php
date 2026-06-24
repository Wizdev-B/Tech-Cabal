<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Post - Tc Articles Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #202442; }
        .sidebar-active { background-color: #F6A5AF; color: #202442 !important; font-weight: 600; }
        .main-card { border-radius: 3rem; background-color: #2E335A; }
        .input-dark { background-color: #202442; border: 1px solid #3c416e; color: white; transition: all 0.3s ease; }
        .input-dark:focus { border-color: #F7D060; box-shadow: 0 0 0 3px rgba(247, 208, 96, 0.2); outline: none; }
        
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fadeInUp 0.6s ease-out forwards; }
        .delay-100 { animation-delay: 0.1s; }
        .delay-200 { animation-delay: 0.2s; }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8 flex justify-center items-center">

    <div class="w-full max-w-[1440px] flex gap-4 lg:gap-10">
        
        <!-- SIDEBAR (Consistent with Admin) -->
        <aside class="w-64 hidden lg:flex flex-col gap-10 py-6">
            <div class="flex items-center gap-3 px-4">
                <a href="/admin">
                    <div class="w-12 h-12 bg-[#F7D060] rounded-2xl flex items-center justify-center shadow-lg cursor-pointer">
                    <span class="text-[#202442] font-bold text-2xl">Tc</span>
                </div>
                </a>
                
                <div>
                    <h1 class="text-white font-bold text-xl tracking-tight">Tc</h1>
                    <p class="text-gray-400 text-sm leading-none">articles</p>
                </div>
            </div>

            <nav class="flex flex-col gap-2">
                <a href="/admin" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-th-large text-lg"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="sidebar-active flex items-center gap-4 px-5 py-3 rounded-2xl transition-all">
                    <i class="fas fa-plus-circle text-lg"></i>
                    <span>Create Post</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-file-alt text-lg"></i>
                    <span>Articles</span>
                </a>
            </nav>

            <div class="mt-auto px-6">
                <p class="text-gray-600 text-sm font-medium">Verison 1.0.1</p>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 main-card shadow-2xl p-6 lg:p-12 flex flex-col gap-10 overflow-hidden animate-fade-up">
            
            <header class="flex justify-between items-center border-b border-[#3c416e] pb-8">
                <div>
                    <h2 class="text-white text-4xl font-bold">New Article</h2>
                    <p class="text-gray-400 font-medium mt-1">Compose a fresh story for your audience</p>
                </div>
                <a href="/admin" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2 font-semibold">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </header>

            <!-- CREATE FORM -->
            <form action="/posts" method="POST" enctype="multipart/form-data" class="flex flex-col gap-8">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 animate-fade-up delay-100">
                    <!-- Title Input -->
                    <div class="flex flex-col gap-2">
                        <label for="title" class="text-gray-300 font-bold text-lg flex items-center gap-2">
                            <i class="fas fa-heading text-[#F7D060] text-sm"></i> Title
                        </label>
                        <input type="text" name="title" required
                               class="w-full input-dark rounded-2xl py-4 px-6 placeholder-gray-500 font-medium"
                               placeholder="Enter a compelling title">
                    </div>

                    <!-- Author Input -->
                    <div class="flex flex-col gap-2">
                        <label for="author" class="text-gray-300 font-bold text-lg flex items-center gap-2">
                            <i class="fas fa-user-edit text-[#F7D060] text-sm"></i> Author
                        </label>
                        <input type="text" name="author" required
                               class="w-full input-dark rounded-2xl py-4 px-6 placeholder-gray-500 font-medium"
                               placeholder="Your name">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 animate-fade-up delay-100">
                    <!-- Category Select -->
                    <div class="flex flex-col gap-2">
                        <label for="category_id" class="text-gray-300 font-bold text-lg flex items-center gap-2">
                            <i class="fas fa-tags text-[#F7D060] text-sm"></i> Category
                        </label>
                        <div class="relative">
                            <select name="category_id" required class="w-full input-dark rounded-2xl py-4 px-6 appearance-none cursor-pointer font-medium">
                                <option value="" disabled selected>Select a category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <div class="absolute right-6 top-1/2 -translate-y-1/2 pointer-events-none text-gray-400">
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>
                    </div>

                    <!-- Image Upload -->
                    <div class="flex flex-col gap-2">
                        <label for="image" class="text-gray-300 font-bold text-lg flex items-center gap-2">
                            <i class="fas fa-image text-[#F7D060] text-sm"></i> Cover Image
                        </label>
                        <div class="relative group">
                            <input type="file" name="image" id="image" accept="image/*" class="hidden">
                            <label for="image" class="w-full input-dark rounded-2xl py-4 px-6 flex items-center justify-between cursor-pointer hover:border-[#F7D060] transition-all">
                                <span class="text-gray-500 font-medium" id="file-name">Choose an image...</span>
                                <i class="fas fa-cloud-upload-alt text-[#F7D060]"></i>
                            </label>
                        </div>
                    </div>
                </div>

                <!-- Content Area -->
                <div class="flex flex-col gap-2 animate-fade-up delay-200">
                    <label for="content" class="text-gray-300 font-bold text-lg flex items-center gap-2">
                        <i class="fas fa-align-left text-[#F7D060] text-sm"></i> Article Content
                    </label>
                    <textarea name="content" required rows="8" 
                              class="w-full input-dark rounded-3xl py-4 px-6 leading-relaxed placeholder-gray-500 font-medium"
                              placeholder="Tell your story..."></textarea>
                </div>

                <!-- Action Button -->
                <div class="flex justify-end mt-4 animate-fade-up delay-200">
                    <button type="submit" class="bg-[#F7D060] text-[#202442] px-12 py-4 rounded-2xl font-bold text-lg hover:scale-105 hover:shadow-[0_0_25px_rgba(247,208,96,0.3)] transition-all flex items-center gap-3">
                        <i class="fas fa-paper-plane"></i>
                        Publish Story
                    </button>
                </div>

            </form>

        </main>

    </div>

    <script>
        // Simple script to update file name display
        document.getElementById('image').addEventListener('change', function(e) {
            var fileName = e.target.files[0] ? e.target.files[0].name : "Choose an image...";
            document.getElementById('file-name').textContent = fileName;
        });
    </script>

</body>
</html>