<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Deni Market</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center p-4 hero-gradient">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">
            <!-- Header -->
            <div class="hero-gradient text-white text-center py-8 px-6">
                <div class="w-16 h-16 mx-auto mb-3 bg-white/20 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-shop text-3xl"></i>
                </div>
                <h2 class="text-2xl font-bold">Deni Market Admin</h2>
                <p class="text-white/80 mt-1">Masuk ke dashboard admin</p>
            </div>
            
            <!-- Form -->
            <div class="p-6 sm:p-8">
                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 px-4 py-3 rounded-xl flex items-center">
                        <i class="bi bi-exclamation-circle mr-2"></i>
                        {{ $errors->first() }}
                    </div>
                @endif
                
                <form action="{{ route('admin.login') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                <i class="bi bi-envelope"></i>
                            </span>
                            <input type="email" name="email" class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" value="{{ old('email') }}" placeholder="Email" required autofocus>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-gray-400">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password" name="password" class="w-full pl-11 pr-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="Password" required>
                        </div>
                    </div>
                    
                    <div class="flex items-center">
                        <input type="checkbox" name="remember" id="remember" class="w-4 h-4 text-indigo-600 border-gray-300 rounded focus:ring-indigo-500">
                        <label for="remember" class="ml-2 text-sm text-gray-600">Ingat saya</label>
                    </div>
                    
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl font-semibold transition-all transform hover:scale-[1.02] flex items-center justify-center shadow-lg shadow-indigo-200">
                        <i class="bi bi-box-arrow-in-right mr-2"></i>Masuk
                    </button>
                </form>
                
                <div class="text-center mt-6">
                    <a href="{{ route('home') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium inline-flex items-center">
                        <i class="bi bi-arrow-left mr-1"></i>Kembali ke Toko
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
