@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
<section class="py-8 md:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col lg:flex-row gap-6 lg:gap-8">
            <!-- Filters Sidebar -->
            <div class="w-full lg:w-72 flex-shrink-0">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-4 sm:p-6 sticky top-24">
                    <h5 class="font-semibold text-gray-900 text-lg mb-4 flex items-center">
                        <i class="bi bi-funnel mr-2 text-indigo-600"></i>Filter
                    </h5>
                    
                    <form action="{{ route('products.index') }}" method="GET" class="space-y-4">
                        <!-- Search -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Produk</label>
                            <input type="text" name="search" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="Nama produk..." value="{{ request('search') }}">
                        </div>
                        
                        <!-- Categories -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <select name="category" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors bg-white">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <!-- Sort -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                            <select name="sort" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors bg-white">
                                <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama A-Z</option>
                            </select>
                        </div>
                        
                        <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 px-4 rounded-xl font-medium transition-colors flex items-center justify-center">
                            <i class="bi bi-search mr-2"></i>Cari
                        </button>
                        
                        @if(request()->hasAny(['search', 'category', 'sort']))
                            <a href="{{ route('products.index') }}" class="w-full block text-center bg-gray-100 hover:bg-gray-200 text-gray-700 py-2.5 px-4 rounded-xl font-medium transition-colors">
                                <i class="bi bi-x-circle mr-2"></i>Reset Filter
                            </a>
                        @endif
                    </form>
                </div>
            </div>
            
            <!-- Products Grid -->
            <div class="flex-1">
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2 mb-6">
                    <h4 class="text-xl sm:text-2xl font-bold text-gray-900">
                        @if(request('category'))
                            {{ $categories->firstWhere('slug', request('category'))->name ?? 'Produk' }}
                        @else
                            Semua Produk
                        @endif
                    </h4>
                    <span class="text-gray-500 text-sm">{{ $products->total() }} produk ditemukan</span>
                </div>
                
                @if($products->count() > 0)
                    <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 gap-3 sm:gap-4 md:gap-6">
                        @foreach($products as $product)
                        <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                            <a href="{{ route('products.show', $product->slug) }}" class="block">
                                <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-gray-400">
                                            <i class="bi bi-image text-4xl"></i>
                                        </div>
                                    @endif
                                </div>
                            </a>
                            <div class="p-3 sm:p-4">
                                <span class="inline-block px-2 py-1 bg-indigo-100 text-indigo-600 text-xs font-medium rounded-full mb-2">
                                    {{ $product->category->name }}
                                </span>
                                <h5 class="font-semibold text-gray-900 text-sm sm:text-base mb-1 line-clamp-2">
                                    <a href="{{ route('products.show', $product->slug) }}" class="hover:text-indigo-600 transition-colors">
                                        {{ Str::limit($product->name, 25) }}
                                    </a>
                                </h5>
                                <p class="text-xs text-gray-500 mb-2">Stok: {{ $product->stock }}</p>
                                <div class="flex items-center justify-between">
                                    <span class="text-base sm:text-lg font-bold text-indigo-600">{{ $product->formatted_price }}</span>
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="1">
                                        <button type="submit" class="w-9 h-9 sm:w-10 sm:h-10 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full flex items-center justify-center transition-colors shadow-md" title="Tambah ke Keranjang">
                                            <i class="bi bi-cart-plus"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Pagination -->
                    <div class="mt-8 flex justify-center">
                        {{ $products->withQueryString()->links() }}
                    </div>
                @else
                    <div class="text-center py-16">
                        <i class="bi bi-inbox text-6xl text-gray-300 mb-4"></i>
                        <h5 class="text-xl font-medium text-gray-500 mb-2">Tidak ada produk ditemukan</h5>
                        <p class="text-gray-400">Coba ubah filter pencarian Anda</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
