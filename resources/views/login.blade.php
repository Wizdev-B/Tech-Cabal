<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ZP Articles</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #202442; }
        .login-card { border-radius: 3rem; }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <div class="w-full max-w-md flex flex-col gap-8">
        
        <!-- Logo Section -->
        <div class="flex flex-col items-center gap-4">
            <div class="w-16 h-16 bg-[#F7D060] rounded-2xl flex items-center justify-center shadow-xl">
                <span class="text-[#202442] font-bold text-3xl">A</span>
            </div>
            <div class="text-center">
                <h1 class="text-white font-bold text-3xl tracking-tight">Welcome Back</h1>
                <p class="text-gray-400 font-medium">Log in to manage your articles</p>
            </div>
        </div>

        <!-- Login Card -->
        <main class="bg-white login-card shadow-2xl p-8 md:p-12">
            <form action="/login" method="POST" class="flex flex-col gap-6">
                @csrf
                
                <!-- Name Field -->
                <div class="flex flex-col gap-2">
                    <label for="name" class="text-[#202442] font-bold text-sm ml-2">Name</label>
                    <div class="relative">
                        <i class="far fa-user absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="text" name="name" required
                               class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 pl-12 pr-6 focus:outline-none focus:ring-2 focus:ring-[#F7D060] focus:border-[#F7D060] transition-all text-gray-700 font-medium"
                               placeholder="Your name">
                    </div>
                </div>

                <!-- Email Field -->
                <div class="flex flex-col gap-2">
                    <label for="email" class="text-[#202442] font-bold text-sm ml-2">Email Address</label>
                    <div class="relative">
                        <i class="far fa-envelope absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="email" name="email" required
                               class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 pl-12 pr-6 focus:outline-none focus:ring-2 focus:ring-[#F7D060] focus:border-[#F7D060] transition-all text-gray-700 font-medium"
                               placeholder="email@example.com">
                    </div>
                </div>

                <!-- Password Field -->
                <div class="flex flex-col gap-2">
                    <div class="flex justify-between items-center ml-2">
                        <label for="password" class="text-[#202442] font-bold text-sm">Password</label>
                        <a href="#" class="text-xs font-bold text-[#F7D060] hover:underline">Forgot?</a>
                    </div>
                    <div class="relative">
                        <i class="fas fa-lock absolute left-5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                        <input type="password" name="password" required
                               class="w-full bg-gray-50 border border-gray-100 rounded-2xl py-4 pl-12 pr-6 focus:outline-none focus:ring-2 focus:ring-[#F7D060] focus:border-[#F7D060] transition-all text-gray-700 font-medium"
                               placeholder="••••••••">
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" 
                        class="w-full bg-[#F7D060] text-[#202442] font-bold py-4 rounded-2xl mt-4 hover:scale-[1.02] active:scale-[0.98] transition-all shadow-lg shadow-yellow-500/20">
                    Sign In
                </button>

                <div class="text-center mt-4">
                    <p class="text-gray-400 text-sm">Don't have an account? <a href="#" class="text-[#202442] font-bold hover:underline">Contact Admin</a></p>
                </div>
            </form>
        </main>

        <!-- Footer Info -->
        <footer class="text-center">
            <p class="text-gray-600 text-xs font-medium uppercase tracking-widest">ZP Articles &copy; 2026</p>
        </footer>

    </div>

</body>
</html>