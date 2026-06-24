<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#2B1120] text-white font-sans">
     <header class="flex flex-wrap justify-between gap-4 items-center mb-7 p-4 bg-[#2B1120] border-b border-t border-[#4A3541] sticky top-0 z-20">
        <div class="text-lg font-black tracking-widest uppercase">
            <a href="/">
                 <img src="https://c76c7bbc41.mjedge.net/wp-content/uploads/tc/2025/11/tc-logo-3-300x67-1.png" width="180" height="40" alt="TechCabal Logo">
            </a>
        </div>
       <nav class="flex flex-wrap gap-5 text-sm">
            <a href="#" class="text-white no-underline">Quick Links</a> |
            <a href="#" class="text-white no-underline">2026 Predictions</a>
            <a href="#" class="text-white no-underline">The Builders' List 2025</a>
            <a href="#" class="text-white no-underline">Calculate</a>
            <a href="#" class="text-white no-underline">Jobs</a>
       </nav>

       <div class="flex gap-4 items-center">
        <select name="language" id="language" class="bg-[#2B1120] text-white">
            <option value="en">English</option>
            <option value="fr">French</option>
            <option value="es">Spanish</option>
        </select>

        <p class="text-white">Search</p>
        <p class="text-white">Menu</p>
       </div>
       </header>

       <section class='w-[70%] mx-auto text-center py-7 leading-relaxed'>
       
            <p class="text-[#EC2913] text-base">{{ $post->category->name }}</p>
            <h1 class="text-white">{{ $post->title }}</h1>
            <p class="text-[#EC2913] text-sm my-2">By {{ $post->author }}</p>
            <p class="my-2 text-white">{{ $post->created_at->format('F j, Y') }}</p>
       

        <button class="bg-white text-black px-3 py-3 rounded-2xl cursor-pointer block mx-auto mt-5">Get TC updates in your Newsfeed</button>

            <div class="flex items-center">
                <img class="w-[800px] max-w-[800px] mt-[2rem] mr-[4rem]" src="{{ $post->image }}" alt="{{ $post->title }}">
            </div>
            
        
       

       </section>

       <section class='grid grid-cols-6 gap-5 py-7 border-b border-[#4A3541] w-11/12 mx-auto mb-8'>
        <div class='col-span-1 flex flex-col gap-2'>
            <div class='sticky z-10 top-36 flex flex-col gap-2'>
                 <h4 class='text-sm text-white ml-32'>Share</h4>
                 <div class="bg-white w-12 h-12 p-1 rounded-lg cursor-pointer gap-2 ml-32 text-2xl flex flex-col justify-center items-center">
                    <i class='fa-brands fa-facebook text-[#EC2913]'></i>
                    </div>
                    <div class="bg-white w-12 h-12 p-1 rounded-lg cursor-pointer gap-2 ml-32 text-2xl flex flex-col justify-center items-center">
                      <i class='fa-brands fa-twitter text-[#EC2913]'></i>
                    </div>
                
                    <div class="bg-white w-12 h-12 p-1 rounded-lg cursor-pointer gap-2 ml-32 text-2xl flex flex-col justify-center items-center">
                      <i class='fa-brands fa-linkedin text-[#EC2913]'></i>
                    </div>
                   
                    <div class="bg-white w-12 h-12 p-1 rounded-lg cursor-pointer gap-2 ml-32 text-2xl flex flex-col justify-center items-center">
                      <i class='fa-brands fa-whatsapp text-[#EC2913]'></i>
                    </div>
            
                    <div class="bg-white w-12 h-12 p-1 rounded-lg cursor-pointer gap-2 ml-32 text-2xl flex flex-col justify-center items-center">
                      <i class='fa-brands fa-instagram text-[#EC2913]'></i>
                    </div>
                
                </div>
          
         
            </div>
           
        </div>
        <div class='col-span-3'>
          
             <p class='leading-7 mt-5 text-left text-white'>{!! $post->content !!}</p>
         
        </div>
        <div class='col-span-2 grid auto-rows-max gap-5'>
            <div class=''>
               <img src=''>
            </div>
             <div class='gap-5 p-5'>
                <h3 class="text-white">More from this author</h3>
              
                    @foreach($side_post as $posts)
                      @if ($post->author == $posts->author)
                      <a href="/blogs/{{ $posts->id }}" class="no-underline text-inherit">
                    <p class="text-[#EC2913] text-base">{{ $posts->category->name }}</p>
                    <div class='inline-flex flex-wrap w-44 align-middle mb-4'>
                         <h4 class="mt-0.5 text-left text-white">{{ substr($posts->title, 0, 50) }}...</h4>
                    </div>
                   
                    <img class="w-28 rounded-lg h-auto mt-2 inline align-middle mb-4" src="{{ $post->image }}" alt="{{ $post->title }}">
                    </a>
                     @endif
                @endforeach
               
                
            </div>
        </div>
       </section>

       <section class="grid grid-cols-2 gap-5 w-11/12 mx-auto mb-16 mt-12 p-10 border-b border-[#4A3541]">
           
           
              
                     @foreach ($find_posts as $post)
                      <a href="/blogs/{{ $post->id }}" class="no-underline text-inherit">
                    <img class=' w-[900px] w-max-[900px] h-[300px] align-middle' src="{{$post->image}}" alt="">
                    </a>
                
                
                <div class="flex flex-col">
                    <h4 class='text-[#EC2913] text-xl mb-4'>Read Next</h4>
                     <p class='text-[#EC2913] text-xl mb-4'>{{$post->category->name}}</p>
                    <h3 class='text-xl mb-4 text-white'>{{ substr($post->title, 0, 50) }}...</h3>
                    <p class='my-2 text-white'>{{ $post->author }} | {{ $post->created_at->format('F j, Y') }}</p>
                </div>
                 @endforeach
               
           
       </section>

       <section class="grid grid-cols-3 gap-5 w-4/5 mb-16 ml-8 mt-32">
        @foreach ($show as $post)
        <a href="/blogs/{{ $post->id }}" class="no-underline text-inherit">
        <div class="">
              <img class='w-64 h-36' src="{{$post->image}}" alt="">
            <div class="w-4/5">
                <p class='text-[#EC2913] mb-1'>{{$post->category->name}}</p>
                <h4 class='mb-1 text-white'>{{ substr($post->title, 0, 50) }}...</h4>
                <p class='my-1 text-white'>{{ $post->author }} | {{ $post->created_at->format('F j, Y') }}</p>
            </div>
        </div>
          </a>
        @endforeach
        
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
</body>
</html>
        