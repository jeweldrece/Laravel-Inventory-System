<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Notifications\LowStockNotification;
use Illuminate\Support\Facades\Notification;

class ProductController extends Controller
{
    /**
     * Display products
     */
    public function index(Request $request)
    {
        $query = Product::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('price', 'like', "%{$search}%");
            });
        }

        // Category Filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sort Stock
        if ($request->sort == 'asc') {
            $query->orderBy('stock', 'asc');
        } elseif ($request->sort == 'desc') {
            $query->orderBy('stock', 'desc');
        } else {
            $query->latest();
        }

        $products = $query->paginate(10)->withQueryString();

        $categories = Product::select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $lowStocks = Product::whereColumn('stock', '<=', 'minimum_stock')->get();

        $transactions = Transaction::with('product')
            ->latest()
            ->take(10)
            ->get();

        return view('products.index', [
            'products' => $products,
            'categories' => $categories,
            'lowStocks' => $lowStocks,
            'transactions' => $transactions,
            'totalProducts' => Product::count(),
            'lowStockCount' => $lowStocks->count(),
        ]);
    }

    /**
     * Store Product
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|max:255',
            'category' => 'required|max:255',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        Product::create([
            'product_name' => $request->product_name,
            'category' => $request->category,
            'stock' => $request->stock,
            'minimum_stock' => $request->minimum_stock,
            'price' => $request->price,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product added successfully.');
    }

    /**
     * Edit Product
     */
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    /**
     * Update Product
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'product_name' => 'required|max:255',
            'category' => 'required|max:255',
            'stock' => 'required|integer|min:0',
            'minimum_stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $product->update([
            'product_name' => $request->product_name,
            'category' => $request->category,
            'stock' => $request->stock,
            'minimum_stock' => $request->minimum_stock,
            'price' => $request->price,
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Delete Product
     */
   public function destroy(Product $product)
{
    $product->delete();

    return redirect()
        ->route('products.index')
        ->with('success', 'Product deleted successfully.');
}

public function exportPDF()
{
    $products = Product::orderBy('product_name')->get();

    $pdf = Pdf::loadView('products.pdf', compact('products'));

    return $pdf->download('Inventory_Report.pdf');
}
public function exportCSV()
{
    $products = Product::orderBy('product_name')->get();

    $fileName = 'Inventory_Report.csv';

    $headers = [
        'Content-Type' => 'text/csv',
        'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        'Pragma' => 'no-cache',
        'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
        'Expires' => '0',
    ];

    $callback = function () use ($products) {

        $file = fopen('php://output', 'w');

        // CSV Header
        fputcsv($file, [
            'ID',
            'Product Name',
            'Category',
            'Stock',
            'Minimum Stock',
            'Price',
            'Status'
        ]);

        // Product Data
        foreach ($products as $product) {

            $status = $product->stock <= $product->minimum_stock
                ? 'Low Stock'
                : 'Available';

            fputcsv($file, [
                $product->id,
                $product->product_name,
                $product->category,
                $product->stock,
                $product->minimum_stock,
                number_format($product->price, 2),
                $status,
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
}

    /**
     * Stock In
     */
    public function stockIn(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product->increment('stock', $request->quantity);

        Transaction::create([
            'product_id' => $product->id,
            'type' => 'Stock In',
            'quantity' => $request->quantity,
            'remarks' => 'Stock added',
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Stock added successfully.');
    }

    /**
     * Stock Out
     */
    public function stockOut(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        if ($request->quantity > $product->stock) {
            return redirect()
                ->route('products.index')
                ->with('error', 'Insufficient stock.');
        }

        $product->decrement('stock', $request->quantity);
        // Refresh product data
$product->refresh();

// Send low stock email
if ($product->stock <= $product->minimum_stock) {

    $users = User::all();

    Notification::send(
        $users,
        new LowStockNotification($product)
    );

}

        Transaction::create([
            'product_id' => $product->id,
            'type' => 'Stock Out',
            'quantity' => $request->quantity,
            'remarks' => 'Stock released',
        ]);

        return redirect()
            ->route('products.index')
            ->with('success', 'Stock released successfully.');
    }
}
    