<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css'>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#2B1120] text-white font-sans max-w-screen">
    <header class="flex flex-wrap justify-between gap-4 items-center mb-7 p-4 bg-[#2B1120] border-b border-t border-[#4A3541] sticky top-0">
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

    
    <h1 class="flex justify-center py-2 mb-12 text-white">{{ $show_cat->name }}</h1>
    

    <section class="grid grid-cols-2 gap-5 w-11/12 mx-auto mb-16">
        @foreach ($find as $post)
        <a href="/blogs/{{ $post->id }}" class="no-underline text-inherit">
        <div class="">
            <div class='flex gap-2'>
                <div class=''>
                    <img src="{{$post->image}}" alt="" class="w-64 h-36 align-middle cursor-pointer">
                </div>
                <div class='flex flex-col w-1/2 cursor-pointer'>
                    <p class='text-sm text-[#EC2913] cursor-pointer my-2'>{{$post->category->name}}</p>
                    <h3 class='text-xl my-2 text-white'>{{$post->title}}</h3>
                    <p class="my-2 text-white">{{$post->author}} | {{$post->created_at->format('F j, Y') }}</p>
                </div>
            </div>
            
        </div>
        </a>
         @endforeach
    </section>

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
