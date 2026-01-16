@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6">
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Produk</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ number_format($totalProducts) }}</h3>
            </div>
            <div class="w-12 h-12 bg-indigo-100 rounded-xl flex items-center justify-center text-indigo-600">
                <i class="bi bi-box-seam text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Pesanan</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ number_format($totalOrders) }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-100 rounded-xl flex items-center justify-center text-emerald-600">
                <i class="bi bi-receipt text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Pendapatan</p>
                <h3 class="text-xl sm:text-2xl font-bold text-gray-900">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 bg-amber-100 rounded-xl flex items-center justify-center text-amber-600">
                <i class="bi bi-currency-dollar text-xl"></i>
            </div>
        </div>
    </div>
    
    <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm text-gray-500 mb-1">Total Pelanggan</p>
                <h3 class="text-2xl sm:text-3xl font-bold text-gray-900">{{ number_format($totalCustomers) }}</h3>
            </div>
            <div class="w-12 h-12 bg-sky-100 rounded-xl flex items-center justify-center text-sky-600">
                <i class="bi bi-people text-xl"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Recent Orders -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100 flex justify-between items-center">
                <h5 class="font-semibold text-gray-900">Pesanan Terbaru</h5>
                <a href="{{ route('admin.orders.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">Lihat Semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">No. Pesanan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Pelanggan</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($recentOrders as $order)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="font-medium text-indigo-600 hover:text-indigo-700">
                                        {{ $order->order_number }}
                                    </a>
                                </td>
                                <td class="px-5 py-4 hidden sm:table-cell text-sm text-gray-600">{{ $order->customer_name }}</td>
                                <td class="px-5 py-4 font-medium text-gray-900 text-sm">{{ $order->formatted_total }}</td>
                                <td class="px-5 py-4">
                                    @php
                                        $statusColors = [
                                            'pending' => 'bg-amber-100 text-amber-700',
                                            'processing' => 'bg-blue-100 text-blue-700',
                                            'shipped' => 'bg-indigo-100 text-indigo-700',
                                            'delivered' => 'bg-emerald-100 text-emerald-700',
                                            'cancelled' => 'bg-red-100 text-red-700',
                                        ];
                                    @endphp
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-gray-500">
                                    <i class="bi bi-inbox text-3xl mb-2 block"></i>
                                    Belum ada pesanan
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Low Stock & Status -->
    <div class="space-y-6">
        <!-- Low Stock Alert -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900 flex items-center">
                    <i class="bi bi-exclamation-triangle text-amber-500 mr-2"></i>Stok Rendah
                </h5>
            </div>
            <div class="divide-y divide-gray-100">
                @forelse($lowStockProducts as $product)
                    <div class="px-5 py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center overflow-hidden">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <i class="bi bi-box text-gray-400"></i>
                                @endif
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 text-sm">{{ Str::limit($product->name, 18) }}</p>
                                <p class="text-xs text-gray-500">{{ $product->category->name }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $product->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                            {{ $product->stock }} pcs
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center">
                        <i class="bi bi-check-circle text-3xl text-emerald-500 mb-2 block"></i>
                        <p class="text-gray-500 text-sm">Semua stok aman</p>
                    </div>
                @endforelse
            </div>
            @if($lowStockProducts->count() > 0)
                <div class="px-5 py-3 bg-gray-50 text-center">
                    <a href="{{ route('admin.inventory.index') }}" class="text-sm text-indigo-600 hover:text-indigo-700 font-medium">
                        Kelola Inventory <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            @endif
        </div>
        
        <!-- Order Status -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900">Status Pesanan</h5>
            </div>
            <div class="p-5 space-y-3">
                @php
                    $statuses = [
                        'pending' => ['label' => 'Pending', 'color' => 'bg-amber-500'],
                        'processing' => ['label' => 'Diproses', 'color' => 'bg-blue-500'],
                        'shipped' => ['label' => 'Dikirim', 'color' => 'bg-indigo-500'],
                        'delivered' => ['label' => 'Selesai', 'color' => 'bg-emerald-500'],
                        'cancelled' => ['label' => 'Batal', 'color' => 'bg-red-500'],
                    ];
                @endphp
                @foreach($statuses as $key => $status)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full {{ $status['color'] }}"></span>
                            <span class="text-sm text-gray-600">{{ $status['label'] }}</span>
                        </div>
                        <span class="font-semibold text-gray-900">{{ $orderStats[$key] ?? 0 }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
