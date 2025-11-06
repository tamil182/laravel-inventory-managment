<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\AuditLog;
use App\Repositories\ProductRepository;

class ProductController extends Controller
{
    protected $productRepo;

    public function __construct(ProductRepository $productRepo)
    {
        $this->productRepo = $productRepo;
    }

   public function index()
    {
        $products = Product::latest()->paginate(10);
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Map product_name to name for database
        Product::create([
            'name' => $request->product_name, // Map to 'name' column
            'category' => $request->category,
            'stock' => $request->stock,
            'price' => $request->price,
            'description' => $request->description,
            // Add image handling when you implement it
        ]);

        return redirect()->route('invent.product.index')->with('success', 'Product added successfully!');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'product_name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $product->update([
            'name' => $request->product_name,
            'category' => $request->category,
            'price' => $request->price,
            'description' => $request->description,
        ]);

        return redirect()->route('invent.product.index')->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('invent.product.index')->with('success', 'Product deleted successfully!');
    }

    public function addStock($id)
    {
        $product = Product::findOrFail($id);
        return view('products.add_stock', compact('product'));
    }

    public function storeStock(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product->increment('stock', $request->quantity);

        // Comment out StockHistory if the model doesn't exist
        // StockHistory::create([
        //     'product_id' => $product->id,
        //     'quantity' => $request->quantity,
        //     'type' => 'add',
        // ]);

        return redirect()->route('invent.product.index')->with('success', 'Stock updated successfully!');
    }

    // ADD THIS MISSING METHOD
    public function updateStock(Request $request, $id)
    {
        return $this->storeStock($request, $id);
    }
}