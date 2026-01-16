@extends('layouts.app')

@section('title', $product->name)

@section('content')
<section class="py-8 md:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="mb-6 md:mb-8">
            <ol class="flex flex-wrap items-center text-sm text-gray-500 gap-2">
                <li><a href="{{ route('home') }}" class="hover:text-indigo-600 transition-colors">Beranda</a></li>
                <li><i class="bi bi-chevron-right text-xs"></i></li>
                <li><a href="{{ route('products.index') }}" class="hover:text-indigo-600 transition-colors">Produk</a></li>
                <li><i class="bi bi-chevron-right text-xs"></i></li>
                <li><a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-indigo-600 transition-colors">{{ $product->category->name }}</a></li>
                <li><i class="bi bi-chevron-right text-xs"></i></li>
                <li class="text-gray-900 font-medium truncate max-w-[150px]">{{ $product->name }}</li>
            </ol>
        </nav>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 lg:gap-12">
            <!-- Product Image -->
            <div>
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full aspect-square object-cover">
                    @else
                        <div class="w-full aspect-square bg-gray-100 flex items-center justify-center">
                            <i class="bi bi-image text-6xl text-gray-300"></i>
                        </div>
                    @endif
                </div>
            </div>
            
            <!-- Product Details -->
            <div>
                <span class="inline-block px-3 py-1 bg-indigo-100 text-indigo-600 text-sm font-medium rounded-full mb-4">
                    {{ $product->category->name }}
                </span>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-gray-900 mb-4">{{ $product->name }}</h1>
                
                <div class="flex flex-wrap items-center gap-4 mb-6">
                    <span class="text-3xl sm:text-4xl font-bold text-indigo-600">{{ $product->formatted_price }}</span>
                    @if($product->stock > 0)
                        <span class="inline-flex items-center px-3 py-1.5 bg-emerald-100 text-emerald-700 rounded-full text-sm font-medium">
                            <i class="bi bi-check-circle-fill mr-1.5"></i>Stok: {{ $product->stock }}
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1.5 bg-red-100 text-red-700 rounded-full text-sm font-medium">
                            <i class="bi bi-x-circle-fill mr-1.5"></i>Habis
                        </span>
                    @endif
                </div>
                
                @if($product->description)
                    <div class="mb-6">
                        <h5 class="font-semibold text-gray-900 mb-2">Deskripsi Produk</h5>
                        <p class="text-gray-600 leading-relaxed">{!! nl2br(e($product->description)) !!}</p>
                    </div>
                @endif
                
                @if($product->stock > 0)
                    <form action="{{ route('cart.add') }}" method="POST" class="mb-6">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                        
                        <div class="flex flex-wrap items-center gap-4 mb-6">
                            <label class="text-gray-700 font-medium">Jumlah:</label>
                            <div class="flex items-center border border-gray-200 rounded-xl overflow-hidden">
                                <button type="button" onclick="decreaseQty()" class="w-10 h-10 sm:w-12 sm:h-12 bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-center text-gray-600">
                                    <i class="bi bi-dash"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" class="w-14 sm:w-16 h-10 sm:h-12 text-center border-0 focus:ring-0" value="1" min="1" max="{{ $product->stock }}">
                                <button type="button" onclick="increaseQty()" class="w-10 h-10 sm:w-12 sm:h-12 bg-gray-50 hover:bg-gray-100 transition-colors flex items-center justify-center text-gray-600">
                                    <i class="bi bi-plus"></i>
                                </button>
                            </div>
                        </div>
                        
                        <button type="submit" class="w-full sm:w-auto bg-indigo-600 hover:bg-indigo-700 text-white px-8 py-3.5 rounded-xl font-semibold transition-all transform hover:scale-[1.02] flex items-center justify-center shadow-lg shadow-indigo-200">
                            <i class="bi bi-cart-plus mr-2 text-lg"></i>Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <div class="bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 rounded-xl mb-6 flex items-center">
                        <i class="bi bi-exclamation-triangle mr-3 text-lg"></i>
                        <span>Produk ini sedang tidak tersedia. Silakan cek kembali nanti.</span>
                    </div>
                @endif
                
                <!-- Features -->
                <div class="grid grid-cols-3 gap-3 sm:gap-4">
                    <div class="text-center p-3 sm:p-4 bg-gray-50 rounded-xl">
                        <i class="bi bi-truck text-xl sm:text-2xl text-indigo-600 mb-2"></i>
                        <p class="text-xs sm:text-sm text-gray-600">Pengiriman Cepat</p>
                    </div>
                    <div class="text-center p-3 sm:p-4 bg-gray-50 rounded-xl">
                        <i class="bi bi-shield-check text-xl sm:text-2xl text-emerald-600 mb-2"></i>
                        <p class="text-xs sm:text-sm text-gray-600">Garansi Produk</p>
                    </div>
                    <div class="text-center p-3 sm:p-4 bg-gray-50 rounded-xl">
                        <i class="bi bi-arrow-repeat text-xl sm:text-2xl text-amber-600 mb-2"></i>
                        <p class="text-xs sm:text-sm text-gray-600">Bisa Retur</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Related Products -->
        @if($relatedProducts->count() > 0)
            <div class="mt-12 md:mt-16 lg:mt-20">
                <h4 class="text-xl sm:text-2xl font-bold text-gray-900 mb-6">Produk Terkait</h4>
                <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 md:gap-6">
                    @foreach($relatedProducts as $related)
                    <div class="bg-white rounded-2xl overflow-hidden shadow-sm border border-gray-100 card-hover">
                        <a href="{{ route('products.show', $related->slug) }}" class="block">
                            <div class="aspect-[4/3] overflow-hidden bg-gray-100">
                                @if($related->image)
                                    <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->name }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-gray-400">
                                        <i class="bi bi-image text-4xl"></i>
                                    </div>
                                @endif
                            </div>
                        </a>
                        <div class="p-3 sm:p-4">
                            <h6 class="font-semibold text-gray-900 text-sm sm:text-base mb-2 line-clamp-2">
                                <a href="{{ route('products.show', $related->slug) }}" class="hover:text-indigo-600 transition-colors">
                                    {{ Str::limit($related->name, 25) }}
                                </a>
                            </h6>
                            <span class="text-base font-bold text-indigo-600">{{ $related->formatted_price }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>

@push('scripts')
<script>
    const maxStock = {{ $product->stock }};
    
    function increaseQty() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) < maxStock) {
            input.value = parseInt(input.value) + 1;
        }
    }
    
    function decreaseQty() {
        const input = document.getElementById('quantity');
        if (parseInt(input.value) > 1) {
            input.value = parseInt(input.value) - 1;
        }
    }
</script>
@endpush
@endsection
