@extends('layouts.app')

@section('title', 'Pesanan Berhasil')

@section('content')
<section class="py-8 md:py-12 lg:py-16">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Success Header -->
        <div class="text-center mb-8 md:mb-10">
            <div class="w-20 h-20 sm:w-24 sm:h-24 mx-auto mb-4 bg-emerald-100 rounded-full flex items-center justify-center">
                <i class="bi bi-check-lg text-3xl sm:text-4xl text-emerald-600"></i>
            </div>
            <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">Pesanan Berhasil Dibuat!</h2>
            <p class="text-gray-500">Terima kasih telah berbelanja. Pesanan Anda sedang diproses.</p>
        </div>
        
        <!-- Order Details -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mb-6">
            <div class="px-5 sm:px-6 py-4 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                <h5 class="font-semibold text-gray-900">Detail Pesanan</h5>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-amber-100 text-amber-800">
                    {{ ucfirst($order->status) }}
                </span>
            </div>
            <div class="p-5 sm:p-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Nomor Pesanan</p>
                        <p class="font-bold text-lg text-indigo-600">{{ $order->order_number }}</p>
                    </div>
                    <div class="sm:text-right">
                        <p class="text-sm text-gray-500 mb-1">Tanggal Pesanan</p>
                        <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                
                <hr class="border-gray-100 mb-6">
                
                <h6 class="font-semibold text-gray-900 mb-4">Informasi Pengiriman</h6>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 text-sm">
                    <div>
                        <p class="text-gray-500 mb-1">Nama Penerima</p>
                        <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Email</p>
                        <p class="font-medium text-gray-900">{{ $order->customer_email }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">No. Telepon</p>
                        <p class="font-medium text-gray-900">{{ $order->customer_phone }}</p>
                    </div>
                    <div>
                        <p class="text-gray-500 mb-1">Alamat Pengiriman</p>
                        <p class="font-medium text-gray-900">{{ $order->shipping_address }}</p>
                    </div>
                </div>
                
                <hr class="border-gray-100 mb-6">
                
                <h6 class="font-semibold text-gray-900 mb-4">Produk yang Dipesan</h6>
                <div class="space-y-3">
                    @foreach($order->items as $item)
                        <div class="flex justify-between items-center py-2 {{ !$loop->last ? 'border-b border-gray-50' : '' }}">
                            <div>
                                <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                <p class="text-sm text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->product_price, 0, ',', '.') }}</p>
                            </div>
                            <span class="font-semibold text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
                
                <hr class="border-gray-100 my-4">
                
                <div class="space-y-2 text-sm sm:text-base">
                    <div class="flex justify-between text-gray-600">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600">
                        <span>Ongkos Kirim</span>
                        <span class="text-emerald-600">Gratis</span>
                    </div>
                    <hr class="border-gray-100">
                    <div class="flex justify-between items-center">
                        <span class="font-semibold text-gray-900 text-lg">Total</span>
                        <span class="text-xl sm:text-2xl font-bold text-indigo-600">{{ $order->formatted_total }}</span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Info Alert -->
        <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-xl mb-6 flex items-start">
            <i class="bi bi-info-circle text-lg mr-3 mt-0.5"></i>
            <p class="text-sm">Simpan nomor pesanan <strong>{{ $order->order_number }}</strong> untuk tracking pesanan Anda. Kami akan menghubungi Anda melalui email atau telepon untuk konfirmasi pembayaran.</p>
        </div>
        
        <!-- Actions -->
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-colors">
                <i class="bi bi-bag mr-2"></i>Lanjut Belanja
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center justify-center border border-gray-300 text-gray-700 px-6 py-3 rounded-xl font-medium hover:bg-gray-50 transition-colors">
                <i class="bi bi-house mr-2"></i>Ke Beranda
            </a>
        </div>
    </div>
</section>
@endsection
