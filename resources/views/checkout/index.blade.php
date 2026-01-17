@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<section class="py-8 md:py-12 lg:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6 md:mb-8 flex items-center">
            <i class="bi bi-credit-card mr-3 text-indigo-600"></i>Checkout
        </h2>
        
        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 lg:grid-cols-5 gap-6 lg:gap-8">
                <!-- Shipping Form -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                        <div class="px-5 sm:px-6 py-4 border-b border-gray-100">
                            <h5 class="font-semibold text-gray-900 flex items-center">
                                <i class="bi bi-person mr-2 text-indigo-600"></i>Informasi Pengiriman
                            </h5>
                        </div>
                        <div class="p-5 sm:p-6 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input type="text" name="customer_name" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('customer_name') border-red-500 @enderror" value="{{ old('customer_name', Auth::guard('customer')->user()->name ?? '') }}" required>
                                @error('customer_name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-red-500">*</span></label>
                                    <input type="email" name="customer_email" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('customer_email') border-red-500 @enderror" value="{{ old('customer_email', Auth::guard('customer')->user()->email ?? '') }}" required>
                                    @error('customer_email')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon <span class="text-red-500">*</span></label>
                                    <input type="text" name="customer_phone" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('customer_phone') border-red-500 @enderror" value="{{ old('customer_phone', Auth::guard('customer')->user()->phone ?? '') }}" placeholder="08xxxxxxxxxx" required>
                                    @error('customer_phone')
                                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Pengiriman <span class="text-red-500">*</span></label>
                                <textarea name="shipping_address" rows="3" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors @error('shipping_address') border-red-500 @enderror" placeholder="Alamat lengkap (Jalan, RT/RW, Kelurahan, Kecamatan, Kota, Kode Pos)" required>{{ old('shipping_address', Auth::guard('customer')->user()->address ?? '') }}</textarea>
                                @error('shipping_address')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Catatan (opsional)</label>
                                <textarea name="notes" rows="2" class="w-full px-4 py-3 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition-colors" placeholder="Catatan khusus untuk pesanan Anda">{{ old('notes') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Order Summary -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
                        <div class="px-5 sm:px-6 py-4 border-b border-gray-100">
                            <h5 class="font-semibold text-gray-900 flex items-center">
                                <i class="bi bi-bag mr-2 text-indigo-600"></i>Ringkasan Pesanan
                            </h5>
                        </div>
                        <div class="p-5 sm:p-6 space-y-4">
                            @foreach($cartItems as $item)
                                <div class="flex items-center gap-3 {{ !$loop->last ? 'pb-4 border-b border-gray-100' : '' }}">
                                    <div class="w-12 h-12 sm:w-14 sm:h-14 flex-shrink-0 bg-gray-100 rounded-xl overflow-hidden">
                                        @if($item['product']->image)
                                            <img src="{{ asset('storage/' . $item['product']->image) }}" alt="{{ $item['product']->name }}" class="w-full h-full object-cover">
                                        @else
                                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                                <i class="bi bi-box"></i>
                                            </div>
                                        @endif
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <h6 class="text-sm font-medium text-gray-900 truncate">{{ Str::limit($item['product']->name, 25) }}</h6>
                                        <p class="text-xs text-gray-500">{{ $item['quantity'] }} x {{ $item['product']->formatted_price }}</p>
                                    </div>
                                    <span class="font-semibold text-gray-900 text-sm">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 sm:p-6">
                        <div class="space-y-3 text-sm sm:text-base">
                            <div class="flex justify-between text-gray-600">
                                <span>Subtotal</span>
                                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between text-gray-600">
                                <span>Ongkos Kirim</span>
                                <span class="text-emerald-600 font-medium">Gratis</span>
                            </div>
                            <hr class="border-gray-100">
                            <div class="flex justify-between items-center">
                                <span class="font-semibold text-gray-900">Total Pembayaran</span>
                                <span class="text-xl sm:text-2xl font-bold text-indigo-600">Rp {{ number_format($total, 0, ',', '.') }}</span>
                            </div>
                        </div>
                        
                        <button type="submit" class="mt-6 w-full bg-indigo-600 hover:bg-indigo-700 text-white py-3.5 rounded-xl font-semibold transition-all transform hover:scale-[1.02] flex items-center justify-center shadow-lg shadow-indigo-200">
                            <i class="bi bi-check-circle mr-2"></i>Buat Pesanan
                        </button>
                        
                        <a href="{{ route('cart.index') }}" class="mt-3 w-full inline-flex items-center justify-center px-5 py-2.5 border border-gray-300 text-gray-700 rounded-xl font-medium hover:bg-gray-50 transition-colors">
                            <i class="bi bi-arrow-left mr-2"></i>Kembali ke Keranjang
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
