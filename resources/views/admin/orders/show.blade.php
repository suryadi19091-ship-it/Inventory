@extends('layouts.admin')

@section('title', 'Detail Pesanan')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <a href="{{ route('admin.orders.index') }}" class="text-indigo-600 hover:text-indigo-700 text-sm font-medium inline-flex items-center mb-1">
            <i class="bi bi-arrow-left mr-1"></i>Kembali
        </a>
        <h4 class="text-xl sm:text-2xl font-bold text-gray-900">Pesanan {{ $order->order_number }}</h4>
    </div>
    @php
        $statusColors = [
            'pending' => 'bg-amber-100 text-amber-700',
            'processing' => 'bg-blue-100 text-blue-700',
            'shipped' => 'bg-indigo-100 text-indigo-700',
            'delivered' => 'bg-emerald-100 text-emerald-700',
            'cancelled' => 'bg-red-100 text-red-700',
        ];
    @endphp
    <span class="inline-flex px-4 py-1.5 rounded-full text-sm font-semibold {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
        {{ ucfirst($order->status) }}
    </span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Items & Customer Info -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Items -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900">Produk yang Dipesan</h5>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Produk</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Harga</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Qty</th>
                            <th class="px-5 py-3 text-right text-xs font-semibold text-gray-500 uppercase">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden flex-shrink-0">
                                            @if($item->product && $item->product->image)
                                                <img src="{{ asset('storage/' . $item->product->image) }}" alt="" class="w-full h-full object-cover">
                                            @else
                                                <i class="bi bi-box text-gray-400"></i>
                                            @endif
                                        </div>
                                        <span class="font-medium text-gray-900">{{ $item->product_name }}</span>
                                    </div>
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-600 hidden sm:table-cell">Rp {{ number_format($item->product_price, 0, ',', '.') }}</td>
                                <td class="px-5 py-4 text-sm text-gray-900">{{ $item->quantity }}</td>
                                <td class="px-5 py-4 text-right font-medium text-gray-900">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right text-sm text-gray-600">Subtotal</td>
                            <td class="px-5 py-3 text-right font-medium">Rp {{ number_format($order->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <td colspan="3" class="px-5 py-3 text-right text-sm text-gray-600">Ongkos Kirim</td>
                            <td class="px-5 py-3 text-right font-medium text-emerald-600">Gratis</td>
                        </tr>
                        <tr class="border-t border-gray-200">
                            <td colspan="3" class="px-5 py-4 text-right font-semibold">Total</td>
                            <td class="px-5 py-4 text-right text-xl font-bold text-indigo-600">{{ $order->formatted_total }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
        
        <!-- Customer Info -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900">Informasi Pengiriman</h5>
            </div>
            <div class="p-5 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-500 mb-1">Nama Penerima</p>
                    <p class="font-medium text-gray-900">{{ $order->customer_name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Email</p>
                    <p class="font-medium text-gray-900">{{ $order->customer_email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">No. Telepon</p>
                    <p class="font-medium text-gray-900">{{ $order->customer_phone }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-500 mb-1">Tanggal Pesanan</p>
                    <p class="font-medium text-gray-900">{{ $order->created_at->format('d M Y, H:i') }}</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-sm text-gray-500 mb-1">Alamat Pengiriman</p>
                    <p class="font-medium text-gray-900">{{ $order->shipping_address }}</p>
                </div>
                @if($order->notes)
                    <div class="sm:col-span-2">
                        <p class="text-sm text-gray-500 mb-1">Catatan</p>
                        <p class="text-gray-700">{{ $order->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Update Status & Timeline -->
    <div class="space-y-6">
        <!-- Update Status -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900">Update Status</h5>
            </div>
            <div class="p-5">
                <form action="{{ route('admin.orders.update', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status Pesanan</label>
                        <select name="status" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                            <option value="delivered" {{ $order->status == 'delivered' ? 'selected' : '' }}>Selesai</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Batal</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl font-medium transition-colors flex items-center justify-center">
                        <i class="bi bi-check-lg mr-2"></i>Update Status
                    </button>
                </form>
                
                @if($order->status !== 'cancelled')
                    <div class="mt-4 bg-amber-50 border border-amber-200 text-amber-800 px-3 py-2 rounded-lg text-sm flex items-start">
                        <i class="bi bi-info-circle mr-2 mt-0.5"></i>
                        <span>Jika dibatalkan, stok akan dikembalikan otomatis.</span>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Timeline -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900">Timeline</h5>
            </div>
            <div class="p-5 space-y-4">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-emerald-500 text-white rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="bi bi-check text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 text-sm">Pesanan Dibuat</p>
                        <p class="text-xs text-gray-500">{{ $order->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 bg-gray-400 text-white rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="bi bi-clock text-sm"></i>
                    </div>
                    <div>
                        <p class="font-medium text-gray-900 text-sm">Terakhir Diupdate</p>
                        <p class="text-xs text-gray-500">{{ $order->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
