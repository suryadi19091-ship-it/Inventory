<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\InventoryTransaction;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index(Request $request)
    {
        $query = InventoryTransaction::with('product');
        
        // Filter by product
        if ($request->has('product') && $request->product) {
            $query->where('product_id', $request->product);
        }
        
        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        $transactions = $query->latest()->paginate(15);
        $products = Product::all();
        
        // Low stock products
        $lowStockProducts = Product::whereColumn('stock', '<=', 'min_stock')
            ->with('category')
            ->get();
        
        return view('admin.inventory.index', compact('transactions', 'products', 'lowStockProducts'));
    }

    public function adjust(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string',
        ]);
        
        $product = Product::findOrFail($request->product_id);
        
        // Validate stock for 'out' type
        if ($request->type === 'out' && $product->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }
        
        // Update stock
        if ($request->type === 'in') {
            $product->increment('stock', $request->quantity);
        } elseif ($request->type === 'out') {
            $product->decrement('stock', $request->quantity);
        } else {
            // Adjustment - set absolute value
            $diff = $request->quantity - $product->stock;
            $product->update(['stock' => $request->quantity]);
        }
        
        // Create transaction
        InventoryTransaction::create([
            'product_id' => $product->id,
            'type' => $request->type,
            'quantity' => $request->quantity,
            'notes' => $request->notes ?? 'Penyesuaian manual',
        ]);
        
        return back()->with('success', 'Stok berhasil diperbarui!');
    }
}
