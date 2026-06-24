<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Category - Tc Articles Admin</title>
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
    </style>
</head>
<body class="min-h-screen p-4 md:p-8 flex justify-center items-center">

    <div class="w-full max-w-[1440px] flex gap-4 lg:gap-10">
        
        <!-- SIDEBAR (Consistent with Admin) -->
        <aside class="w-64 hidden lg:flex flex-col gap-10 py-6">
            <div class="flex items-center gap-3 px-4">
                <a href="/admin">
                    <div class="w-12 h-12 bg-[#F7D060] rounded-2xl flex items-center justify-center shadow-lg">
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
                <a href="/postes" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-plus-circle text-lg"></i>
                    <span>Create Post</span>
                </a>
                <a href="#" class="sidebar-active flex items-center gap-4 px-5 py-3 rounded-2xl transition-all">
                    <i class="fas fa-tags text-lg"></i>
                    <span>Add Category</span>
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
                    <h2 class="text-white text-4xl font-bold">New Category</h2>
                    <p class="text-gray-400 font-medium mt-1">Define a new classification for your articles</p>
                </div>
                <a href="/admin" class="text-gray-400 hover:text-white transition-colors flex items-center gap-2 font-semibold">
                    <i class="fas fa-arrow-left"></i>
                    Back to Dashboard
                </a>
            </header>

            <!-- ADD CATEGORY FORM -->
            <div class="max-w-2xl">
                <form action='/add' method="POST" class="flex flex-col gap-8">
                    @csrf
                    
                    <div class="flex flex-col gap-2">
                        <label for="name" class="text-gray-300 font-bold text-lg flex items-center gap-2">
                            <i class="fas fa-folder-plus text-[#F7D060] text-sm"></i> Category Name
                        </label>
                        <div class="relative">
                            <i class="fas fa-pencil-alt absolute left-5 top-1/2 -translate-y-1/2 text-gray-500"></i>
                            <input type="text" name="name" required
                                   class="w-full input-dark rounded-2xl py-4 pl-14 pr-6 placeholder-gray-500 font-medium"
                                   placeholder="e.g. Technology, Lifestyle, Business">
                        </div>
                    </div>

                    <!-- Action Button -->
                    <div class="flex justify-start">
                        <button type="submit" class="bg-[#F7D060] text-[#202442] px-12 py-4 rounded-2xl font-bold text-lg hover:scale-105 hover:shadow-[0_0_25px_rgba(247,208,96,0.3)] transition-all flex items-center gap-3">
                            <i class="fas fa-plus"></i>
                            Add Category
                        </button>
                    </div>
                </form>
            </div>

            <!-- Helpful Tip Section -->
            <div class="mt-auto bg-[#202442] bg-opacity-50 border border-[#3c416e] rounded-3xl p-6">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-blue-500 bg-opacity-20 rounded-xl flex items-center justify-center text-blue-400">
                        <i class="fas fa-info-circle"></i>
                    </div>
                    <div>
                        <h4 class="text-white font-bold">Quick Tip</h4>
                        <p class="text-gray-400 text-sm mt-1">Categories help organize your content and make it easier for readers to find relevant articles. Choose names that are concise and descriptive.</p>
                    </div>
                </div>
            </div>

        </main>

    </div>

</body>
</html>