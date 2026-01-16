@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<section class="py-8 md:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 md:mb-8 flex items-center">
            <i class="bi bi-cart3 mr-3 text-indigo-600"></i>Keranjang Belanja
        </h2>
        
        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        @foreach($cartItems as $item)
                            <div class="p-4 sm:p-6 {{ !$loop->last ? 'border-b border-gray-100' : '' }}">
                                <div class="flex gap-4">
                                    <!-- Product Image -->
                                    <div class="flex-shrink-0 w-20 h-20 sm:w-24 sm:h-24 bg-gray-100 rounded-xl overflow-hidden">
                                        @if($item['product']->image)
                                            <img src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['product']->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <i class="bi bi-image text-2xl"></i>
                                            </div>
                                        @endif
                                    </div>
                                    
                                    <!-- Product Details -->
                                    <div class="flex-1 min-w-0">
                                        <h6 class="font-semibold text-gray-900 text-sm sm:text-base mb-1">
                                            <a href="{{ route('products.show', $item['product']->slug) }}" class="hover:text-indigo-600 transition-colors line-clamp-2">
                                                {{ $item['product']->name }}
                                            </a>
                                        </h6>
                                        <p class="text-xs sm:text-sm text-gray-500 mb-2">{{ $item['product']->category->name }}</p>
                                        <p class="text-indigo-600 font-semibold">{{ $item['product']->formatted_price }}</p>
                                    </div>
                                    
                                    <!-- Quantity & Actions -->
                                    <div class="flex flex-col items-end justify-between">
                                        <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="flex items-center">
                                            @csrf
                                            @method('PUT')
                                            <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['product']->stock }}" class="w-14 sm:w-16 h-9 text-center border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500" onchange="this.form.submit()">
                                        </form>
                                        
                                        <div class="flex items-center gap-3 mt-2">
                                            <span class="text-base sm:text-lg font-bold text-gray-900">
                                                Rp {{ number_format($item['subtotal'], 0, ',', '.') }}
                                            </span>
                                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="w-8 h-8 text-red-500 hover:text-red-600 hover:bg-red-50 rounded-lg transition-colors flex items-center justify-center" title="Hapus">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    
                    <div class="flex flex-col sm:flex-row justify-between gap-3 mt-4">
                        <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors">
                            <i class="bi bi-arrow-left mr-2"></i>Lanjut Belanja
                        </a>
                        <form action="{{ route('cart.clear') }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Kosongkan keranjang?')" class="w-full sm:w-auto inline-flex items-center justify-center px-5 py-2.5 border border-red-200 text-red-600 rounded-xl font-medium hover:bg-red-50 transition-colors">
                                <i class="bi bi-trash mr-2"></i>Kosongkan
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6 sticky top-24">
                        <h5 class="font-semibold text-gray-900 text-lg mb-4">Ringkasan Pesanan</h5>
                        
                        <div class="space-y-3 text-sm sm:text-base">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal ({{ count($cartItems) }} produk)</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span class="text-emerald-600 font-medium">Gratis</span>
                            </div>
                            <hr class="border-gray-100">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-gray-900">Total</span>
                                <span class="text-xl sm:text-2xl font-bold text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <a href="{{ route('checkout.index') }}" class="mt-6 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3.5 rounded-xl font-semibold transition-all transform hover:scale-[1.02] flex items-center justify-center shadow-lg shadow-indigo-200">
                            <i class="bi bi-credit-card mr-2"></i>Checkout
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="text-center py-16 md:py-24">
                <i class="bi bi-cart-x text-6xl sm:text-8xl text-gray-200 mb-6"></i>
                <h4 class="text-xl sm:text-2xl font-semibold text-gray-500 mb-2">Keranjang Belanja Kosong</h4>
                <p class="text-gray-400 mb-6">Anda belum menambahkan produk ke keranjang</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-colors">
                    <i class="bi bi-bag mr-2"></i>Mulai Belanja
                </a>
            </div>
        @endif
    </div>
</section>
@endsection
