@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-gradient text-white py-16 md:py-24 lg:py-32 relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-10">
        <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=&quot;60&quot; height=&quot;60&quot; viewBox=&quot;0 0 60 60&quot; xmlns=&quot;http://www.w3.org/2000/svg&quot;%3E%3Cg fill=&quot;none&quot; fill-rule=&quot;evenodd&quot;%3E%3Cg fill=&quot;%23ffffff&quot; fill-opacity=&quot;0.4&quot;%3E%3Cpath d=&quot;M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z&quot;/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    </div>
    
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            <div class="text-center lg:text-left">
                <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 md:mb-6 leading-tight">
                    Belanja Online<br class="hidden sm:block">
                    <span class="text-yellow-300">Mudah & Aman</span>
                </h1>
                <p class="text-base sm:text-lg md:text-xl opacity-90 mb-6 md:mb-8 max-w-lg mx-auto lg:mx-0">
                    Temukan berbagai produk berkualitas dengan harga terbaik. Pengiriman cepat ke seluruh Indonesia.
                </p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center bg-white text-indigo-600 hover:bg-yellow-300 hover:text-indigo-700 px-6 sm:px-8 py-3 sm:py-4 rounded-full font-semibold text-base sm:text-lg transition-all transform hover:scale-105 shadow-lg">
                    <i class="bi bi-bag mr-2"></i>Mulai Belanja
                </a>
            </div>
            <div class="hidden lg:flex justify-center">
                <img src="https://illustrations.popsy.co/amber/online-shopping.svg" alt="Shopping" class="w-full max-w-md animate-fade-in">
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
@if($categories->count() > 0)
<section class="py-12 md:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8 md:mb-12">
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-2">Kategori Produk</h2>
            <p class="text-gray-500">Pilih kategori favorit Anda</p>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 sm:gap-4 md:gap-6">
            @foreach($categories as $category)
            <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group">
                <div class="bg-gray-50 hover:bg-indigo-50 rounded-2xl p-4 sm:p-6 text-center transition-all duration-300 card-hover border border-gray-100 hover:border-indigo-200">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-12 h-12 sm:w-16 sm:h-16 mx-auto mb-3 object-cover rounded-xl">
                    @else
                        <div class="w-12 h-12 sm:w-16 sm:h-16 mx-auto mb-3 bg-indigo-100 rounded-xl flex items-center justify-center">
                            <i class="bi bi-box-seam text-xl sm:text-2xl text-indigo-600"></i>
                        </div>
                    @endif
                    <h6 class="font-semibold text-gray-900 text-sm sm:text-base mb-1 group-hover:text-indigo-600 transition-colors">{{ $category->name }}</h6>
                    <span class="text-xs sm:text-sm text-gray-500">{{ $category->active_products_count }} Produk</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Featured Products -->
@if($featuredProducts->count() > 0)
<section class="py-12 md:py-16 lg:py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 md:mb-12">
            <div>
                <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-1">Produk Terbaru</h2>
                <p class="text-gray-500">Koleksi produk terbaru kami</p>
            </div>
            <a href="{{ route('products.index') }}" class="inline-flex items-center text-indigo-600 hover:text-indigo-700 font-semibold transition-colors">
                Lihat Semua <i class="bi bi-arrow-right ml-2"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
            @foreach($featuredProducts as $product)
            <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                <a href="{{ route('products.show', $product->slug) }}" class="block">
                    <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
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
                            {{ Str::limit($product->name, 30) }}
                        </a>
                    </h5>
                    <div class="flex items-center justify-between mt-3">
                        <span class="text-base sm:text-lg font-bold text-indigo-600">{{ $product->formatted_price }}</span>
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="w-9 h-9 sm:w-10 sm:h-10 bg-emerald-500 hover:bg-emerald-600 text-white rounded-full flex items-center justify-center transition-colors shadow-md hover:shadow-lg" title="Tambah ke Keranjang">
                                <i class="bi bi-cart-plus text-sm sm:text-base"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Features Section -->
<section class="py-12 md:py-16 lg:py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 md:gap-8">
            <div class="text-center p-6 md:p-8">
                <div class="w-16 h-16 md:w-20 md:h-20 mx-auto mb-4 bg-indigo-100 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-truck text-2xl md:text-3xl text-indigo-600"></i>
                </div>
                <h5 class="font-semibold text-gray-900 text-lg mb-2">Pengiriman Cepat</h5>
                <p class="text-gray-500 text-sm md:text-base">Pesanan Anda akan dikirim dengan cepat ke seluruh Indonesia</p>
            </div>
            <div class="text-center p-6 md:p-8">
                <div class="w-16 h-16 md:w-20 md:h-20 mx-auto mb-4 bg-emerald-100 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-shield-check text-2xl md:text-3xl text-emerald-600"></i>
                </div>
                <h5 class="font-semibold text-gray-900 text-lg mb-2">Pembayaran Aman</h5>
                <p class="text-gray-500 text-sm md:text-base">Transaksi dijamin aman dengan berbagai metode pembayaran</p>
            </div>
            <div class="text-center p-6 md:p-8">
                <div class="w-16 h-16 md:w-20 md:h-20 mx-auto mb-4 bg-amber-100 rounded-2xl flex items-center justify-center">
                    <i class="bi bi-headset text-2xl md:text-3xl text-amber-600"></i>
                </div>
                <h5 class="font-semibold text-gray-900 text-lg mb-2">Layanan 24/7</h5>
                <p class="text-gray-500 text-sm md:text-base">Tim support kami siap membantu Anda kapan saja</p>
            </div>
        </div>
    </div>
</section>
@endsection
