<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Admin Deni Market</title>
    
    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    
    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @stack('styles')
</head>
<body class="bg-gray-100 text-gray-900 font-sans">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 w-64 bg-gradient-to-b from-slate-800 to-slate-900 text-white z-50 transform -translate-x-full lg:translate-x-0 transition-transform duration-300">
            <!-- Brand -->
            <div class="h-16 flex items-center px-6 border-b border-slate-700">
                <i class="bi bi-shop text-xl text-indigo-400 mr-3"></i>
                <span class="text-xl font-bold">Deni Market</span>
            </div>
            
            <!-- Navigation -->
            <nav class="p-4 space-y-1">
                <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Menu Utama</p>
                
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-700' }}">
                    <i class="bi bi-speedometer2 mr-3 text-lg"></i>
                    <span>Dashboard</span>
                </a>
                
                <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-3">Produk</p>
                
                <a href="{{ route('admin.categories.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-700' }}">
                    <i class="bi bi-tags mr-3 text-lg"></i>
                    <span>Kategori</span>
                </a>
                
                <a href="{{ route('admin.products.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.products.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-700' }}">
                    <i class="bi bi-box-seam mr-3 text-lg"></i>
                    <span>Produk</span>
                </a>
                
                <a href="{{ route('admin.inventory.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.inventory.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-700' }}">
                    <i class="bi bi-boxes mr-3 text-lg"></i>
                    <span>Inventory</span>
                </a>
                
                <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-3">Penjualan</p>
                
                <a href="{{ route('admin.orders.index') }}" class="flex items-center px-3 py-2.5 rounded-lg transition-colors {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-700' }}">
                    <i class="bi bi-receipt mr-3 text-lg"></i>
                    <span>Pesanan</span>
                </a>
                
                <p class="px-3 text-xs font-semibold text-slate-400 uppercase tracking-wider mt-6 mb-3">Lainnya</p>
                
                <a href="{{ route('home') }}" target="_blank" class="flex items-center px-3 py-2.5 rounded-lg text-slate-300 hover:bg-slate-700 transition-colors">
                    <i class="bi bi-globe mr-3 text-lg"></i>
                    <span>Lihat Toko</span>
                </a>
                
                <form action="{{ route('admin.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="flex items-center w-full px-3 py-2.5 rounded-lg text-slate-300 hover:bg-red-600 hover:text-white transition-colors">
                        <i class="bi bi-box-arrow-left mr-3 text-lg"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
        </aside>
        
        <!-- Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-40 hidden lg:hidden" onclick="toggleSidebar()"></div>
        
        <!-- Main Content -->
        <div class="flex-1 lg:ml-64">
            <!-- Top Navbar -->
            <header class="sticky top-0 z-30 bg-white shadow-sm h-16 flex items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-4">
                    <button onclick="toggleSidebar()" class="lg:hidden p-2 text-gray-600 hover:text-gray-900">
                        <i class="bi bi-list text-2xl"></i>
                    </button>
                    <h1 class="text-lg sm:text-xl font-semibold text-gray-900">@yield('title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-3">
                    <span class="hidden sm:inline text-sm text-gray-600">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <div class="relative">
                        <button onclick="toggleDropdown()" class="w-9 h-9 bg-gray-100 rounded-full flex items-center justify-center text-gray-600 hover:bg-gray-200 transition-colors">
                            <i class="bi bi-person"></i>
                        </button>
                        <div id="user-dropdown" class="hidden absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg border border-gray-100 py-2">
                            <a href="{{ route('admin.profile') }}" class="flex items-center w-full px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                <i class="bi bi-person-gear mr-2"></i> Profile
                            </a>
                            <hr class="my-1 border-gray-100">
                            <form action="{{ route('admin.logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    <i class="bi bi-box-arrow-left mr-2"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-4 sm:p-6">
                <!-- Alerts -->
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-xl flex items-center justify-between">
                        <span class="flex items-center"><i class="bi bi-check-circle-fill mr-2"></i>{{ session('success') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-green-600 hover:text-green-800">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-xl flex items-center justify-between">
                        <span class="flex items-center"><i class="bi bi-exclamation-circle-fill mr-2"></i>{{ session('error') }}</span>
                        <button onclick="this.parentElement.remove()" class="text-red-600 hover:text-red-800">
                            <i class="bi bi-x-lg"></i>
                        </button>
                    </div>
                @endif
                
                @yield('content')
            </main>
        </div>
    </div>
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        
        function toggleDropdown() {
            document.getElementById('user-dropdown').classList.toggle('hidden');
        }
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('user-dropdown');
            const button = event.target.closest('button[onclick="toggleDropdown()"]');
            if (!button && !dropdown.contains(event.target)) {
                dropdown.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>
