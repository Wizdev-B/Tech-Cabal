<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ZP Articles - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #202442; }
        .sidebar-active { background-color: #F6A5AF; color: #202442 !important; font-weight: 600; }
        .main-card { border-radius: 3rem; }
        .bento-card { border-radius: 2rem; }
        .search-bg { background-color: #2E335A; }
    </style>
</head>
<body class="min-h-screen p-4 md:p-8 flex justify-center items-center">

    <div class="w-full max-w-[1440px] flex gap-4 lg:gap-10">
        
        <!-- SIDEBAR -->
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
                <a href="#" class="sidebar-active flex items-center gap-4 px-5 py-3 rounded-2xl transition-all">
                    <i class="fas fa-th-large text-lg"></i>
                    <span>Dashboard</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-file-alt text-lg"></i>
                    <span>My Articles</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-chart-line text-lg"></i>
                    <span>Analytics</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-envelope text-lg"></i>
                    <span>Inbox</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-calendar-alt text-lg"></i>
                    <span>Post Plan</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-dollar-sign text-lg"></i>
                    <span>Earning</span>
                </a>
                <a href="#" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-cog text-lg"></i>
                    <span>Settings</span>
                </a>
                <a href="/logout" class="text-gray-400 flex items-center gap-4 px-5 py-3 rounded-2xl hover:text-white transition-all">
                    <i class="fas fa-sign-out-alt text-lg"></i>
                          <span>Logout</span>
                </a>
            </nav>

            <div class="mt-auto px-6">
                <p class="text-gray-600 text-sm font-medium">Verison 1.0.1</p>
            </div>
        </aside>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 bg-white main-card shadow-2xl p-6 lg:p-10 flex flex-col gap-8">
            
            <!-- TOP HEADER -->
            <header class="flex justify-between items-center">
                <div class="relative w-full max-w-[400px]">
                    <i class="fas fa-search absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" placeholder="Search" class="w-full search-bg text-white rounded-2xl py-3.5 pl-14 pr-6 focus:outline-none placeholder-gray-400">
                </div>

                <div class="flex items-center gap-6">
                    <div class="flex gap-4 border-r pr-6">
                        <button class="text-gray-400 hover:text-[#202442] transition-colors">
                            <i class="far fa-comment-dots text-2xl"></i>
                        </button>
                        <button class="relative text-gray-400 hover:text-[#202442] transition-colors">
                            <i class="far fa-bell text-2xl"></i>
                            <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-[#F6A5AF] rounded-full ring-2 ring-white"></span>
                        </button>
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="text-[#202442] font-semibold text-lg">Sarah Snow</span>
                        <i class="fas fa-chevron-down text-sm text-gray-400"></i>
                        <img src="https://ui-avatars.com/api/?name=Sarah+Snow&background=random" class="w-12 h-12 rounded-2xl" alt="Avatar">
                    </div>
                </div>
            </header>

            <div class="flex flex-col xl:flex-row gap-8">
                
                <!-- LEFT COLUMN -->
                <div class="flex-1 flex flex-col gap-8">
                    
                    <!-- YELLOW BANNER -->
                    <div class="bg-[#F7D060] bento-card p-10 flex justify-between items-center relative overflow-hidden">
                        <div class="z-10">
                            <h2 class="text-[#202442] text-4xl font-bold mb-4">Hello {{Auth::user()->name}}!</h2>
                            <p class="text-[#202442] opacity-80 max-w-xs font-medium leading-relaxed mb-8">
                                Lorem Ipsum is simply dummy text of the printing and typesetting industry.
                            </p>
                            <a href="/postes">
                                 <button class="bg-[#202442] text-white px-10 py-4 rounded-2xl font-bold hover:scale-105 transition-all">
                                Write new post
                            </button>
                            </a>
                           
                        </div>
                        <div class="hidden lg:block z-0">
                            <img src="https://cdni.iconscout.com/illustration/premium/thumb/female-freelancer-working-at-desk-5723707-4780962.png" class="h-56" alt="Illustration">
                        </div>
                    </div>

                    <!-- ARTICLES LIST -->
                    <div>
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-3xl font-bold text-[#202442]">Top articles</h3>
                            <div class="flex items-center gap-2 bg-gray-50 px-5 py-2 rounded-xl text-gray-500 font-semibold cursor-pointer border hover:bg-gray-100 transition-all">
                                <i class="far fa-calendar-alt"></i>
                                <span>January</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </div>
                        </div>

                        <div class="flex flex-col gap-4">
                            @foreach($latest_post as $index => $post)
                            <!-- ARTICLE ITEM -->
                            <div class="group flex items-center gap-6 p-4 rounded-3xl hover:bg-gray-50 transition-all">
                                <span class="text-gray-300 font-bold text-xl w-6">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                                <div class="w-16 h-16 bg-gray-100 rounded-2xl flex items-center justify-center overflow-hidden">
                                    <img src="{{ $post->image }}" class="w-full h-full object-cover" alt="Article Thumbnail">
                                </div>
                                <div class="flex-1 w-full">
                                    <h4 class="text-[#202442] font-bold text-lg leading-tight">{{ $post->title }}</h4>
                                    <p class="text-gray-400 font-medium mt-1">{{ $post->created_at->format('M d, Y') }}</p>
                                </div>
                                <div class="flex items-center gap-8 px-4">
                                    
                                </div>
                                <!-- Actions -->
                                <div class="flex gap-2  group-hover:opacity-100 transition-opacity">
                                    <a href="/edit/{{ $post->id }}" class="w-10 h-10 bg-blue-50 text-blue-500 rounded-xl flex items-center justify-center hover:bg-blue-500 hover:text-white transition-all">
                                        <i class="far fa-edit"></i>
                                    </a>
                                    <a href="/delete/{{ $post->id }}" class="w-10 h-10 bg-red-50 text-red-500 rounded-xl flex items-center justify-center hover:bg-red-500 hover:text-white transition-all">
                                        <i class="far fa-trash-alt"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- RIGHT COLUMN -->
                <div class="w-full xl:w-80 flex flex-col gap-6">
                    
                    <div class="bg-[#E0F7F9] bento-card p-6 flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#202442] rounded-xl flex items-center justify-center text-white">
                            
                        </div>
                        <div>
                            <h4 class="text-[#202442] text-2xl font-bold">{{$all_posts->count()}}</h4>
                            <p class="text-gray-500 font-medium">Total number of posts</p>
                        </div>
                    </div>

                    <div class="bg-[#E8E8FF] bento-card p-6 flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#202442] rounded-xl flex items-center justify-center text-white">
                            <i class="fas fa-pen-nib text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-[#202442] text-2xl font-bold">13</h4>
                            <p class="text-gray-500 font-medium">Articles request</p>
                        </div>
                    </div>

                    <div class="bg-[#FFE5E5] bento-card p-6 flex items-center gap-4">
                        <div class="w-12 h-12 bg-[#202442] rounded-xl flex items-center justify-center text-white">
                            <i class="far fa-clock text-lg"></i>
                        </div>
                        <div>
                            <h4 class="text-[#202442] text-2xl font-bold">03</h4>
                            <p class="text-gray-500 font-medium">Pending articles</p>
                        </div>
                    </div>

                    <!-- CALENDAR -->
                    <div class="bg-[#FFF1E1] bento-card p-6 flex-1 flex flex-col">
                        <div class="flex justify-between items-center mb-6">
                            <h4 class="text-[#202442] font-bold text-lg">Today's artical</h4>
                            <div class="flex items-center gap-1 text-gray-500 text-xs font-bold">
                                <i class="far fa-calendar-alt"></i>
                                <span>January</span>
                                <i class="fas fa-chevron-down text-[8px]"></i>
                            </div>
                        </div>

                        <div class="flex justify-between items-center mb-8 px-2">
                            <i class="fas fa-chevron-left text-xs text-gray-400"></i>
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-gray-400">S</span>
                                <span class="font-bold text-[#202442]">8</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-gray-400">M</span>
                                <span class="font-bold text-[#202442]">9</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-gray-400">T</span>
                                <span class="font-bold text-[#202442]">10</span>
                            </div>
                            <div class="flex flex-col items-center w-10 h-14 bg-[#202442] rounded-full text-white justify-center shadow-lg">
                                <span class="text-[10px] font-bold">W</span>
                                <span class="font-bold">11</span>
                            </div>
                            <div class="flex flex-col items-center">
                                <span class="text-[10px] font-bold text-gray-400">T</span>
                                <span class="font-bold text-[#202442]">12</span>
                            </div>
                            <i class="fas fa-chevron-right text-xs text-gray-400"></i>
                        </div>

                        <div class="flex flex-col gap-6">
                            <div class="flex gap-4">
                                <span class="text-xs font-bold text-[#202442] mt-1">12:30</span>
                                <div class="border-l-2 border-orange-200 pl-4">
                                    <p class="text-sm font-bold text-[#202442] leading-tight">Disney's motion principles in designing interface animations</p>
                                    <p class="text-[10px] font-bold text-gray-400 mt-1 uppercase tracking-wider">Assigned by <span class="text-gray-600">James k</span></p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </main>

    </div>

</body>
</html>
