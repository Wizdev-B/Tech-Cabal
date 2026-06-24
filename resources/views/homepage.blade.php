<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TechCabal</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
   
</head>
<body class="bg-[#2B1120] text-white max-w-screen overflow-x-hidden">
    <header id="header" class="flex flex-wrap justify-between items-center gap-4 mb-7 p-4 bg-[#2B1120] border-b border-t border-[#4A3541] sticky top-0 z-50">
        <div class="text-lg font-extrabold tracking-widest uppercase"><img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2025/11/tc-logo-3-300x67-1.png" width="180" height="40" alt="TechCabal Logo"></div>
       <nav class="flex flex-wrap gap-4 text-sm">
            <a href="#" class="no-underline text-inherit">Quick Links</a> |
            <a href="#" class="no-underline text-inherit">2026 Predictions</a>
            <a href="#" class="no-underline text-inherit">The Builders' List 2025</a>
            <a href="#" class="no-underline text-inherit">Calculate</a>
            <a href="#" class="no-underline text-inherit">Jobs</a>
       </nav>

       <div class="flex gap-4 items-center">
        <select name="language" id="language" class="bg-transparent border border-[#4A3541] rounded px-2 py-1 text-white">
            <option value="en">English</option>
            <option value="fr">French</option>
            <option value="es">Spanish</option>
        </select>

        <p>Search</p>
        <p>
<i class="fas fa-bars text-white"></i></p>
       </div>
    </header>

    @foreach($posts_limit as $post)
    <section class="grid grid-cols-5 gap-4 p-8 max-w-[90%] mx-auto">
      <div class='col-span-3'>
        <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
        <img class="w-[600px] h-auto" src="{{ $post->image }}" width='500'>
        <div class='content'>
            <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
          <h1>{{ substr($post->title, 0, 70) }}...</h1>
          <p class='text-xs text-[#F8FFFF]'>{{ $post->author }} | {{ $post->created_at->format('F j, Y') }}</p>
        </a>  
        </div>
      </div>
       @endforeach
      <div class='col-span-2 -ml-4'>
        @foreach($side_posts as $side_post)
         
        <div class='flex gap-4 mb-4'>
            <a href="/blogs/{{ $side_post->id }}" class="no-underline text-white">
            <img class="w-[250px] h-40 align-middle mb-4" src="{{ $side_post->image }}" > 
            <div class='inline-block ml-4 align-middle'>
            <h4 class='text-base text-[#EC2913]'>{{ $side_post->category->name }}</h4>
            <div class='w-[250px]'>
            <h3 class='text-xl mt-1'>{{ substr($side_post->title, 0, 60) }}...</h3>
            </div>
            <p class='text-xs text-[#F8FFFF]'>{{$side_post->author}} | {{$side_post->created_at->format('F j, Y') }}</p>
            </a>
            </div>
        </div>
      
        @endforeach
      </div>
    </section>

    <section class='grid grid-cols-7 gap-4 mt-9 p-8'>
        
        <div class='col-span-5 grid grid-cols-3 gap-4'>
            @foreach($posts as $post)
           <div>
            <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
             <img class="w-[250px] h-[150px]" src="{{ $post->image }}" >
             <div class='w-[250px]'>
            <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
            <h3 class='text-xl mt-1'>{{ substr($post->title, 0, 30) }}...</h3>
            <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
             </a>
             </div>
           
           </div>
            @endforeach
        </div>
        <div class='col-span-2'>
            <form class='flex flex-col gap-3 border border-gray-300 rounded-2xl p-8 bg-[#FFE1DA] h-full'>
                <h2 class='text-2xl mb-3 text-gray-900'>Get the best African tech newsletters in your inbox</h2>
                <input type="text" id="name" name="name" placeholder="Enter your first name" class="p-2 border border-gray-300 rounded-lg text-sm bg-white text-black">
                <input type="email" id="email" name="email" placeholder="Email address" class="p-2 border border-gray-300 rounded-lg text-sm bg-white text-black">
                <select class='p-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-900'>
                    <option value='Select your country'>Select your country</option>
                   <option value='Nigeria'>Nigeria</option>
                     <option value='Ghana'>Ghana</option>
                        <option value='Kenya'>Kenya</option>
                         <option value='South Africa'>South Africa</option>
                          <option value='Egypt'>Egypt</option>
                </select>

                <select class='p-2 border border-gray-300 rounded-lg text-sm bg-white text-gray-900'>
                   <option value='Select your gender'>Select your gender</option>
                    <option value='Male'>Male</option>
                    <option value='Female'>Female</option>
                    <option value='Other'>Other</option>
                </select>

                <div class='grid grid-cols-4 grid-rows-2'>
                    <input type="checkbox" id="consent" name="consent" class="mb-2">
                    <label for="consent" class="text-sm text-gray-900 inline -ml-4 -mb-5 cursor-pointer "> TC Daily</label>

                    <input type="checkbox" id="consent2" name="consent2" class="mb-2 ">
                    <label for="consent2" class="text-sm text-gray-900 inline -ml-4 -mb-4  cursor-pointer ">Next wave</label>

                    <input type="checkbox" id="consent3" name="consent3" class="mb-2">
                    <label for="consent3" class="text-sm text-gray-900 inline -ml-3 -mb-4 cursor-pointer ">Entering Tech</label>
                </div>
                <button class='p-2 border-0 rounded-lg bg-[#EC2913] text-white text-sm cursor-pointer mt-7' type="submit">Subscribe</button>
            </form>
        </div>
    </section>
    <h3 class='text-xl ml-4 mb-4 mt-8 text-[#EC2913]'>Latest Articles</h3>

<section class="bg-[#FFE1DA] w-[70%] border border-gray-300 rounded-2xl ml-4 mb-8">
    <h2 class='text-[#EC2913] text-2xl font-bold ml-4 p-1'>Press Room</h2>
 <section class='grid grid-cols-3 gap-4 mt-9 p-5 text-gray-900'>
      
        @foreach($posts as $post)
        @if ($post->category->name == 'Partner')
        <div>
            <a href="/blogs/{{ $post->id }}" class="no-underline text-gray-900">
                <img class="rounded-[10px] w-[300px] h-[150px]" src="{{ $post->image }}">
                <h5 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h5>
                 <div class=''>
                <h4>{{ substr($post->title, 0, 70) }}...</h4>
                 </div>
                <p class='text-xs text-gray-900'>{{ $post->author }} | {{ $post->created_at->format('F j, Y') }}</p>
            </a>
        </div>
      @endif
        @endforeach
    </section>
</section>
   

    <!-- Startup -->
     <h3 class='text-[#EC2913] ml-12 mt-24 mb-16'>Startup</h3>

    
    <section class="grid grid-rows-2 w-[70%] gap-8 mt-8 mb-16 ml-4 p-4 border-b border-[#4A3541]">
        <div class="flex gap-4">
            @foreach ($find_post as $post)
          <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
                <img class='w-[600px] h-auto' src="{{$post->image}}" alt="">
                <div>
                    <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
                    <h5 class='text-xl mt-1'>{{ substr($post->title, 0, 50) }}...</h5>
                     <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
                </div>
               </a>
            @endforeach
           
        </div>

       
        <div class="">

             <div class='grid grid-cols-3 gap-4'>
            @foreach($find_side_post as $post)
           
           <div>
            <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
             <img class="w-[250px] h-[150px]" src="{{ $post->image }}" >
             <div class='w-[250px]'>
            <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
            <h3 class='text-xl mt-1'>{{ substr($post->title, 0, 40) }}...</h3>
            <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
             </a> 
             </div>
          
           </div>
         
            @endforeach
        </div>

        </div>

        <a href="/category/{{$category->id}}" class="no-underline"><h3 class="text-[#EC2913] ml-4 mt-8 mb-8">MORE STARTUP <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/01/tc2-more.png" alt="" width='25' height='25' class='inline align-middle ml-2'></h3></a>
    </section>


    <!-- FinTech -->
     <h3 class='text-[#EC2913] ml-12 mt-24 mb-16'>FinTech</h3>
         <section class="grid grid-rows-2 w-[70%] gap-8 mt-8 mb-16 ml-4 p-4 border-b border-[#4A3541]">
        <div class="flex gap-4">
            @foreach ($find_post2 as $post)
          <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
                <img class='w-[600px] h-auto' src="{{$post->image}}" alt="">
                <div>
                    <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
                    <h5 class='text-xl mt-1'>{{ substr($post->title, 0, 50) }}...</h5>
                     <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
                </div>
                 </a>
            @endforeach
           
        </div>

       
        <div class="">

             <div class='grid grid-cols-3 gap-4'>
               
            @foreach($find_side_post2 as $post)
          
           <div>
            <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
             <img class="w-[250px] h-[150px]" src="{{ $post->image }}" >
             <div class='w-[250px]'>
            <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
            <h3 class='text-xl mt-1'>{{ substr($post->title, 0, 40) }}...</h3>
            <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
             </a>
             </div>
          
           </div>
           
            @endforeach
        </div>

        </div>

        <a href="/category/{{$category2->id}}" class="no-underline"><h3 class="text-[#EC2913] ml-4 mt-8 mb-8">MORE FINTECH <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/01/tc2-more.png" alt="" width='25' height='25' class='inline align-middle ml-2'></h3></a>
    </section>

   <!-- Banking -->
     <h3 class='text-[#EC2913] ml-12 mt-24 mb-16'>Banking</h3>
         <section class="grid grid-rows-2 w-[70%] gap-8 mt-8 mb-16 ml-4 p-4 border-b border-[#4A3541]">
        <div class="flex gap-4">
            @foreach ($find_post3 as $post)
            <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
            
                <img class='w-[600px] h-auto' src="{{$post->image}}" alt="">
                <div>
                    <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
                    <h5 class='text-xl mt-1'>{{ substr($post->title, 0, 50) }}...</h5>
                     <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
                </div>
                </a>
            @endforeach
           
        </div>

       
        <div class="">

             <div class='grid grid-cols-3 gap-4'>
               
            @foreach($find_side_post3 as $post)
            
           <div>
            <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
             <img class="w-[250px] h-[150px]" src="{{ $post->image }}" >
             <div class='w-[250px]'>
            <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
            <h3 class='text-xl mt-1'>{{ substr($post->title, 0, 40) }}...</h3>
            <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
             </a>
             </div>
          
           </div>
          
            @endforeach
        </div>

        </div>

        <a href="/category/{{$category3->id}}" class="no-underline"><h3 class="text-[#EC2913] ml-4 mt-8 mb-8">MORE BANKING <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/01/tc2-more.png" alt="" width='25' height='25' class='inline align-middle ml-2'></h3></a>
    </section>

    

    <!-- Companies -->
     <h3 class='text-[#EC2913] ml-12 mt-24 mb-16'>Companies</h3>
         <section class="grid grid-rows-2 w-[70%] gap-8 mt-8 mb-16 ml-4 p-4 border-b border-[#4A3541]">
        <div class="flex gap-4">
            @foreach ($find_post4 as $post)
          <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
                <img class='w-[600px] h-auto' src="{{$post->image}}" alt="">
                <div>
                    <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
                    <h5 class='text-xl mt-1'>{{ substr($post->title, 0, 50) }}...</h5>
                     <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
                </div>
                 </a>
            @endforeach
           
        </div>

       
        <div class="">

             <div class='grid grid-cols-3 gap-4'>
               
            @foreach($find_side_post4 as $post)
          
           <div>
            <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
             <img class="w-[250px] h-[150px]" src="{{ $post->image }}" >
             <div class='w-[250px]'>
            <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
            <h3 class='text-xl mt-1'>{{ substr($post->title, 0, 40) }}...</h3>
            <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
             </a>
             </div>
          
           </div>
           
            @endforeach
        </div>

        </div>

        <a href="/category/{{$category4->id}}" class="no-underline"><h3 class="text-[#EC2913] ml-4 mt-8 mb-8">MORE COMPANIES <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/01/tc2-more.png" alt="" width='25' height='25' class='inline align-middle ml-2'></h3></a>
    </section>
     


    <!-- Features -->
     <h3 class='text-[#EC2913] ml-12 mt-24 mb-16'>Features</h3>
         <section class="grid grid-rows-2 w-[70%] gap-8 mt-8 mb-16 ml-4 p-4 border-b border-[#4A3541]">
        <div class="flex gap-4">
            @foreach ($find_post5 as $post)
           <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
                <img class='w-[600px] h-auto' src="{{$post->image}}" alt="">
                <div>
                    <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
                    <h5 class='text-xl mt-1'>{{ substr($post->title, 0, 50) }}...</h5>
                     <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
                </div>
            @endforeach
           </a>
        </div>

       
        <div class="">

             <div class='grid grid-cols-3 gap-4'>
               
            @foreach($find_side_post5 as $post)
           
           <div>
            <a href="/blogs/{{ $post->id }}" class="no-underline text-white">
             <img class="w-[250px] h-[150px]" src="{{ $post->image }}" >
             <div class='w-[250px]'>
            <h4 class='text-base text-[#EC2913]'>{{ $post->category->name }}</h4>
            <h3 class='text-xl mt-1'>{{ substr($post->title, 0, 40) }}...</h3>
            <p class='text-xs text-[#F8FFFF]'>{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
             </a>
             </div>
          
           </div>
         
            @endforeach
        </div>

        </div>

        <a href="/category/{{$category5->id}}" class="no-underline"><h3 class="text-[#EC2913] ml-4 mt-8 mb-8">MORE FEATURES <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/01/tc2-more.png" alt="" width='25' height='25' class='inline align-middle ml-2'></h3></a>
    </section>
     

    <div class="flex justify-center mb-16">
        <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/03/large_newsletter_banner.jpg" alt="">
    </div>


     <footer class="flex justify-between p-20 bg-black">
        <div class='w-3/10'>
            <img src='https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2025/11/tc-logo-3-300x67-1.png' width='180' height='40' alt='TechCabal Logo'>
            <p class='text-[#919191]'>
                TechCabal is a future-focused publication that speaks to African innovation and technology in depth
            </p>
        </div>
        <div class=''>
            <h4 class='text-[#EC2913] text-xl mb-4'>Follow us</h4>
           
                <i class='fa-brands fa-twitter text-[#EC2913] text-2xl mr-4'></i>
                <i class='fa-brands fa-linkedin text-[#EC2913] text-2xl mr-4'></i>
                <i class='fa-brands fa-tiktok text-[#EC2913] text-2xl mr-4'></i>
                <i class='fa-brands fa-whatsapp text-[#EC2913] text-2xl mr-4'></i>
                <i class='fa-brands fa-facebook text-[#EC2913] text-2xl mr-4'></i>
                <i class='fa-brands fa-instagram text-[#EC2913] text-2xl mr-4'></i>
               
             
               <div class='flex gap-4 mt-2'>
                 <img class='w-12 h-auto inline' src='https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/03/bcm-logo@2x.png'>
                  <p class='text-[#919191]'>Copyright ©2025. All rights reserved. Privacy & Terms.</p>
               </div>
        </div>
    </footer>

    <!-- Menu Overlay -->
    <div id="menuOverlay" class="fixed top-0 left-0 right-0 bg-[#2B1120] z-[100] hidden overflow-y-auto w-full h-[50vh] text-white border-b-2 border-[#EC2913] shadow-2xl">
        <!-- Close button -->
        <div class="absolute top-6 right-8">
            <span id="closeMenu" class="text-3xl cursor-pointer text-gray-400 hover:text-white transition">&#x2715;</span>
        </div>

        <div class="flex flex-col md:flex-row justify-between w-[90%] md:w-[80%] max-w-[1200px] mx-auto mt-12 gap-12 pb-12">
            
            <!-- LEFT: logo / search / toggle / socials -->
            <div class="flex flex-col w-full md:w-[40%] gap-6">
                <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2025/11/tc-logo-3-300x67-1.png"
                     width="180" height="40" alt="TechCabal Logo" class="mb-4">

                <div>
                    <label class="text-[#EC2913] text-sm font-semibold mb-2 block">Search</label>
                    <div class="relative w-full max-w-sm">
                        <input type="text" id="menuSearchInput" class="w-full bg-transparent border border-[#4A3541] rounded-lg py-2 px-4 text-white focus:outline-none focus:border-[#EC2913]">
                        <i class="fas fa-search absolute right-4 top-1/2 transform -translate-y-1/2 text-[#EC2913]"></i>
                    </div>
                </div>

                <div class="flex items-center gap-2 mt-2" id="themeToggle">
                    <div class="flex items-center border border-[#4A3541] rounded-lg p-1 bg-transparent">
                        <div id="dark" class="p-1 px-2 bg-white rounded cursor-pointer transition">
                            <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/03/moon.png" alt="Dark mode" width="16" height="16" style="filter: invert(1);">
                        </div>
                        <div id="light" class="p-1 px-2 rounded cursor-pointer transition">
                            <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2026/03/sun.png" alt="Light mode" width="16" height="16">
                        </div>
                    </div>
                </div>

                <hr class="border-[#EC2913] mt-6 max-w-sm">

                <div class="flex items-center gap-6 mt-2">
                    <span class="text-[#EC2913] text-sm font-semibold">Follow us</span>
                    <div class="flex gap-4 text-[#EC2913] text-lg">
                        <a href="#" class="text-[#EC2913] hover:text-white transition">
                            <svg width="16" height="16" viewBox="0 0 24 24" aria-label="X / Twitter" fill="currentColor">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                        <a href="#" class="text-[#EC2913] hover:text-white transition"><i class="fa-brands fa-linkedin"></i></a>
                        <a href="#" class="text-[#EC2913] hover:text-white transition"><i class="fa-brands fa-tiktok"></i></a>
                        <a href="#" class="text-[#EC2913] hover:text-white transition"><i class="fa-brands fa-whatsapp"></i></a>
                        <a href="#" class="text-[#EC2913] hover:text-white transition"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="text-[#EC2913] hover:text-white transition"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-[#EC2913] hover:text-white transition"><i class="fa-brands fa-youtube"></i></a>
                    </div>
                </div>
            </div>

            <!-- RIGHT: nav columns + bottom links -->
            <div class="flex flex-col w-full md:w-[60%]">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-8">
                    <!-- Column 1: Flagships -->
                    <div class="flex flex-col gap-3">
                        <span class="text-[#EC2913] text-sm font-semibold mb-2">Flagships</span>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Ask An Investor</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Center Stage</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">My Life In Tech</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Factsheet</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Digital Nomads</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">The BackEnd</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Web3</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Quick Fire</a>
                    </div>

                    <!-- Column 2: Newsletters -->
                    <div class="flex flex-col gap-3">
                        <span class="text-[#EC2913] text-sm font-semibold mb-2">Newsletters</span>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">TC Daily</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Entering Tech</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">The Next Wave</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">TC Weekender</a>
                        <a href="#" class="hover:text-[#EC2913] text-sm transition text-white no-underline">Francophone Weekly</a>
                    </div>

                    <!-- Column 3: standalone links -->
                    <div class="flex flex-col gap-3">
                        <a href="#" class="text-[#EC2913] text-sm hover:text-white transition no-underline">Events</a>
                        <a href="#" class="text-[#EC2913] text-sm hover:text-white transition mt-2 no-underline">Reports</a>
                        <a href="#" class="text-[#EC2913] text-sm hover:text-white transition mt-2 no-underline">TC Insights</a>
                        <a href="#" class="text-[#EC2913] text-sm hover:text-white transition mt-2 no-underline">Video</a>
                    </div>
                </div>

                <hr class="border-[#EC2913] mt-12 mb-6 max-w-[80%]">

                <div class="flex gap-6 text-[#EC2913] text-sm font-semibold">
                    <a href="#" class="hover:text-white transition text-[#EC2913] no-underline">About</a>
                    <a href="#" class="hover:text-white transition text-[#EC2913] no-underline">Advertise</a>
                    <a href="#" class="hover:text-[#EC2913] text-sm hover:text-white transition text-[#EC2913] no-underline whitespace-nowrap">Tech Women Lagos</a>
                    <a href="#" class="hover:text-[#EC2913] text-sm hover:text-white transition text-[#EC2913] no-underline whitespace-nowrap">Editorial Policies</a>
                </div>
            </div>

        </div>
    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var menuOverlay = document.getElementById("menuOverlay");
            var openMenuBtn = document.querySelector(".fa-bars");
            if (openMenuBtn) {
                var container = openMenuBtn.parentElement;
                container.style.cursor = "pointer";
                container.addEventListener("click", function() {
                    menuOverlay.classList.remove("hidden");
                    document.body.style.overflow = "hidden"; // Prevent scrolling
                });
            }
            var closeMenuBtn = document.getElementById("closeMenu");
            if (closeMenuBtn) {
                closeMenuBtn.addEventListener("click", function() {
                    menuOverlay.classList.add("hidden");
                    document.body.style.overflow = "auto";
                });
            }

            // Light / Dark Mode Toggle
            const light = document.getElementById('light');
            const dark = document.getElementById('dark');
            const header = document.getElementById('header');

            light.addEventListener('click', () => {
                // Apply light mode to body
                document.body.classList.remove('bg-[#2B1120]', 'text-white');
                document.body.classList.add('bg-white', 'text-black');
                
                // Header
                header.classList.remove('bg-[#2B1120]');
                header.classList.add('bg-white');

                // Change specific text colors dynamically
                document.querySelectorAll('.text-white:not(#menuOverlay *)').forEach(el => {
                    if(!el.closest('footer')) {
                        el.classList.replace('text-white', 'text-black');
                        el.classList.add('theme-toggled-text');
                    }
                });
                document.querySelectorAll('.text-\\[\\#F8FFFF\\]:not(#menuOverlay *)').forEach(el => {
                    el.classList.replace('text-[#F8FFFF]', 'text-gray-600');
                    el.classList.add('theme-toggled-gray');
                });

                // Toggle buttons visual
                light.classList.add('bg-white');
                light.querySelector('img').style.filter = 'invert(1)';
                dark.classList.remove('bg-white');
                dark.querySelector('img').style.filter = 'none';
            });

            dark.addEventListener('click', () => {
                // Apply dark mode to body
                document.body.classList.add('bg-[#2B1120]', 'text-white');
                document.body.classList.remove('bg-white', 'text-black');
                
                // Header
                header.classList.add('bg-[#2B1120]');
                header.classList.remove('bg-white');

                // Revert specific text colors
                document.querySelectorAll('.theme-toggled-text').forEach(el => {
                    el.classList.replace('text-black', 'text-white');
                    el.classList.remove('theme-toggled-text');
                });
                document.querySelectorAll('.theme-toggled-gray').forEach(el => {
                    el.classList.replace('text-gray-600', 'text-[#F8FFFF]');
                    el.classList.remove('theme-toggled-gray');
                });

                // Toggle buttons visual
                dark.classList.add('bg-white');
                dark.querySelector('img').style.filter = 'invert(1)';
                light.classList.remove('bg-white');
                light.querySelector('img').style.filter = 'none';
            });
        });
    </script>
    <div class="hidden bg-white text-black text-gray-600 theme-toggled-text theme-toggled-gray"></div>
</body>
</html>