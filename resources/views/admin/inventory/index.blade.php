@extends('layouts.admin')

@section('title', 'Inventory')

@section('content')
<div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
    <div>
        <h4 class="text-xl sm:text-2xl font-bold text-gray-900">Inventory Management</h4>
        <p class="text-gray-500 text-sm">Kelola stok produk Anda</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Stock Adjustment Form & Low Stock -->
    <div class="space-y-6">
        <!-- Stock Adjustment Form -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900 flex items-center">
                    <i class="bi bi-plus-circle text-indigo-600 mr-2"></i>Penyesuaian Stok
                </h5>
            </div>
            <div class="p-5">
                <form action="{{ route('admin.inventory.adjust') }}" method="POST" class="space-y-4">
                    @csrf
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Produk <span class="text-red-500">*</span></label>
                        <select name="product_id" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white" required>
                            <option value="">Pilih Produk</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->stock }})</option>
                            @endforeach
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipe <span class="text-red-500">*</span></label>
                        <select name="type" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white" required>
                            <option value="in">Stok Masuk (+)</option>
                            <option value="out">Stok Keluar (-)</option>
                            <option value="adjustment">Penyesuaian</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah <span class="text-red-500">*</span></label>
                        <input type="number" name="quantity" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" min="1" required>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Catatan</label>
                        <textarea name="notes" rows="2" class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" placeholder="Contoh: Restok dari supplier"></textarea>
                    </div>
                    
                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white py-2.5 rounded-xl font-medium transition-colors flex items-center justify-center">
                        <i class="bi bi-check-lg mr-2"></i>Simpan
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Low Stock Alert -->
        @if($lowStockProducts->count() > 0)
            <div class="bg-white rounded-2xl shadow-sm border border-amber-200 overflow-hidden">
                <div class="px-5 py-4 border-b border-amber-200 bg-amber-50">
                    <h5 class="font-semibold text-amber-800 flex items-center">
                        <i class="bi bi-exclamation-triangle mr-2"></i>Stok Rendah
                    </h5>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($lowStockProducts as $product)
                        <div class="px-5 py-3 flex items-center justify-between">
                            <div>
                                <p class="font-medium text-gray-900 text-sm">{{ Str::limit($product->name, 18) }}</p>
                                <p class="text-xs text-gray-500">Min: {{ $product->min_stock }}</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium {{ $product->stock == 0 ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700' }}">
                                {{ $product->stock }} pcs
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
    
    <!-- Transaction History -->
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
            <div class="px-5 py-4 border-b border-gray-100">
                <h5 class="font-semibold text-gray-900">Riwayat Transaksi</h5>
            </div>
            
            <!-- Filters -->
            <div class="p-4 border-b border-gray-100">
                <form action="{{ route('admin.inventory.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <select name="product" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                        <option value="">Semua Produk</option>
                        @foreach($products as $product)
                            <option value="{{ $product->id }}" {{ request('product') == $product->id ? 'selected' : '' }}>{{ $product->name }}</option>
                        @endforeach
                    </select>
                    <select name="type" class="px-3 py-2 border border-gray-200 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 bg-white">
                        <option value="">Semua Tipe</option>
                        <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                        <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
                        <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>Penyesuaian</option>
                    </select>
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors">
                        Filter
                    </button>
                </form>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Produk</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase">Qty</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-500 uppercase hidden sm:table-cell">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse($transactions as $transaction)
                            @php
                                $typeColors = [
                                    'in' => 'bg-emerald-100 text-emerald-700',
                                    'out' => 'bg-red-100 text-red-700',
                                    'adjustment' => 'bg-blue-100 text-blue-700',
                                ];
                                $typeLabels = [
                                    'in' => 'Masuk',
                                    'out' => 'Keluar',
                                    'adjustment' => 'Penyesuaian',
                                ];
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-4 text-sm text-gray-600">{{ $transaction->created_at->format('d M Y, H:i') }}</td>
                                <td class="px-5 py-4 font-medium text-gray-900 text-sm">{{ Str::limit($transaction->product->name, 20) }}</td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $typeColors[$transaction->type] ?? 'bg-gray-100 text-gray-700' }}">
                                        {{ $typeLabels[$transaction->type] ?? $transaction->type }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 text-sm">
                                    @if($transaction->type == 'in')
                                        <span class="text-emerald-600 font-medium">+{{ $transaction->quantity }}</span>
                                    @elseif($transaction->type == 'out')
                                        <span class="text-red-600 font-medium">-{{ $transaction->quantity }}</span>
                                    @else
                                        <span class="text-blue-600 font-medium">{{ $transaction->quantity }}</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-sm text-gray-500 hidden sm:table-cell">
                                    {{ $transaction->notes ?? '-' }}
                                    @if($transaction->reference)
                                        <br><span class="text-indigo-600 text-xs">Ref: {{ $transaction->reference }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-12 text-center">
                                    <i class="bi bi-inbox text-4xl text-gray-300 mb-2 block"></i>
                                    <p class="text-gray-500">Belum ada transaksi</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($transactions->hasPages())
                <div class="px-5 py-4 border-t border-gray-100">
                    {{ $transactions->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
