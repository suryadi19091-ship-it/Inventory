<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Deni Market - Belanja Online Mudah dan Aman">
    <title>@yield('title', 'Beranda') - Deni Market</title>
    
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    @stack('styles')
</head>
<body class="bg-gray-50 text-gray-900 font-sans min-h-screen flex flex-col">
    <!-- Navbar -->
    <nav class="glass sticky top-0 z-50 shadow-sm border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <i class="bi bi-shop text-2xl text-indigo-600"></i>
                    <span class="text-xl md:text-2xl font-bold gradient-text">Deni Market</span>
                </a>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-8">
                    <a href="{{ route('home') }}" class="flex items-center text-gray-700 hover:text-indigo-600 font-medium transition-colors {{ request()->routeIs('home') ? 'text-indigo-600' : '' }}">
                        <i class="bi bi-house mr-2"></i> Beranda
                    </a>
                    <a href="{{ route('products.index') }}" class="flex items-center text-gray-700 hover:text-indigo-600 font-medium transition-colors {{ request()->routeIs('products.*') ? 'text-indigo-600' : '' }}">
                        <i class="bi bi-grid mr-2"></i> Produk
                    </a>
                </div>
                
                <!-- Right Menu -->
                <div class="flex items-center space-x-2 sm:space-x-4">
                    <a href="{{ route('cart.index') }}" class="relative inline-flex items-center bg-indigo-100 hover:bg-indigo-200 text-indigo-700 px-3 py-2 sm:px-4 rounded-full font-medium transition-colors">
                        <i class="bi bi-cart3 text-lg"></i>
                        <span class="hidden sm:inline ml-2">Keranjang</span>
                        @php $cartCount = count(session('cart', [])); @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 bg-rose-500 text-white text-xs w-5 h-5 flex items-center justify-center rounded-full font-bold">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                    
                    @if(Auth::guard('customer')->check())
                        <!-- User Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-lg hover:bg-indigo-50 transition-colors">
                                <i class="bi bi-person-circle text-xl"></i>
                                <span class="hidden sm:inline text-sm font-medium">{{ Auth::guard('customer')->user()->name }}</span>
                                <i class="bi bi-chevron-down text-xs"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2 z-50">
                                <div class="px-4 py-2 border-b border-gray-100">
                                    <p class="text-sm font-medium text-gray-900">{{ Auth::guard('customer')->user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ Auth::guard('customer')->user()->email }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center">
                                        <i class="bi bi-box-arrow-right mr-2"></i>Keluar
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex items-center text-gray-700 hover:text-indigo-600 px-3 py-2 rounded-lg hover:bg-indigo-50 font-medium transition-colors">
                            <i class="bi bi-box-arrow-in-right mr-2"></i>Masuk
                        </a>
                        <a href="{{ route('login') }}" class="sm:hidden text-gray-500 hover:text-indigo-600 p-2 transition-colors">
                            <i class="bi bi-person-circle text-xl"></i>
                        </a>
                    @endif
                    
                    <!-- Mobile Menu Button -->
                    <button id="mobile-menu-btn" class="md:hidden p-2 text-gray-600 hover:text-indigo-600 transition-colors">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="hidden md:hidden pb-4 border-t border-gray-100 mt-2 pt-4">
                <a href="{{ route('home') }}" class="flex items-center py-3 px-2 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors {{ request()->routeIs('home') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                    <i class="bi bi-house mr-3 text-lg"></i> Beranda
                </a>
                <a href="{{ route('products.index') }}" class="flex items-center py-3 px-2 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors {{ request()->routeIs('products.*') ? 'text-indigo-600 bg-indigo-50' : '' }}">
                    <i class="bi bi-grid mr-3 text-lg"></i> Produk
                </a>
                @if(Auth::guard('customer')->check())
                    <div class="border-t border-gray-100 mt-2 pt-2">
                        <div class="px-2 py-2 text-sm text-gray-500">{{ Auth::guard('customer')->user()->email }}</div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex items-center w-full py-3 px-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors">
                                <i class="bi bi-box-arrow-right mr-3 text-lg"></i> Keluar
                            </button>
                        </form>
                    </div>
                @else
                    <div class="border-t border-gray-100 mt-2 pt-2">
                        <a href="{{ route('login') }}" class="flex items-center py-3 px-2 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">
                            <i class="bi bi-box-arrow-in-right mr-3 text-lg"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="flex items-center py-3 px-2 text-gray-700 hover:text-indigo-600 hover:bg-indigo-50 rounded-lg transition-colors">
                            <i class="bi bi-person-plus mr-3 text-lg"></i> Daftar
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </nav>
    
    <!-- Alerts -->
    @if(session('success'))
        <div class="fixed top-20 right-4 z-50 animate-slide-in max-w-sm">
            <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl shadow-lg flex items-center">
                <i class="bi bi-check-circle-fill mr-3 text-green-600"></i>
                <span class="flex-1 text-sm">{{ session('success') }}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-green-600 hover:text-green-800">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
    @endif
    
    @if(session('error'))
        <div class="fixed top-20 right-4 z-50 animate-slide-in max-w-sm">
            <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl shadow-lg flex items-center">
                <i class="bi bi-exclamation-circle-fill mr-3 text-red-600"></i>
                <span class="flex-1 text-sm">{{ session('error') }}</span>
                <button onclick="this.parentElement.parentElement.remove()" class="ml-3 text-red-600 hover:text-red-800">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
    @endif
    
    <!-- Main Content -->
    <main class="flex-1">
        @yield('content')
    </main>
    
    <!-- Footer -->
    <footer class="bg-gray-900 text-white pt-12 pb-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <!-- Brand -->
                <div class="col-span-2 md:col-span-1">
                    <div class="flex items-center space-x-2 mb-4">
                        <i class="bi bi-shop text-2xl text-indigo-400"></i>
                        <span class="text-xl font-bold">Deni Market</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed">Platform belanja online terpercaya dengan berbagai produk berkualitas.</p>
                </div>
                
                <!-- Menu -->
                <div>
                    <h4 class="font-semibold mb-4 text-white">Menu</h4>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-gray-400 hover:text-white text-sm transition-colors">Beranda</a></li>
                        <li><a href="{{ route('products.index') }}" class="text-gray-400 hover:text-white text-sm transition-colors">Produk</a></li>
                        <li><a href="{{ route('cart.index') }}" class="text-gray-400 hover:text-white text-sm transition-colors">Keranjang</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h4 class="font-semibold mb-4 text-white">Kontak</h4>
                    <ul class="space-y-2 text-gray-400 text-sm">
                        <li class="flex items-center"><i class="bi bi-envelope mr-2"></i>info@tokoku.com</li>
                        <li class="flex items-center"><i class="bi bi-phone mr-2"></i>+62 812-3456-7890</li>
                        <li class="flex items-center"><i class="bi bi-geo-alt mr-2"></i>Jakarta, Indonesia</li>
                    </ul>
                </div>
                
                <!-- Social -->
                <div>
                    <h4 class="font-semibold mb-4 text-white">Ikuti Kami</h4>
                    <div class="flex space-x-3">
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-indigo-600 rounded-full flex items-center justify-center transition-colors"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-pink-600 rounded-full flex items-center justify-center transition-colors"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-sky-500 rounded-full flex items-center justify-center transition-colors"><i class="bi bi-twitter"></i></a>
                        <a href="#" class="w-10 h-10 bg-gray-800 hover:bg-green-600 rounded-full flex items-center justify-center transition-colors"><i class="bi bi-whatsapp"></i></a>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-10 pt-6 text-center text-gray-500 text-sm">
                <p>&copy; {{ date('Y') }} Deni Market. All rights reserved.</p>
            </div>
        </div>
    </footer>
    
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn')?.addEventListener('click', function() {
            const menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
        
        // Auto-dismiss alerts
        setTimeout(() => {
            document.querySelectorAll('.animate-slide-in').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateX(100%)';
                setTimeout(() => el.remove(), 300);
            });
        }, 5000);
    </script>
    @stack('scripts')
</body>
</html>
