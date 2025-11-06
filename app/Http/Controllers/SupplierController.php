<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class SupplierController extends Controller
{
    // List all suppliers
    public function index()
    {
        $suppliers = Supplier::all();
        return view('suppliers.index', compact('suppliers'));
    }

    // Show create form
    public function create()
    {
        return view('suppliers.create');
    }

    // Store new supplier
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        Supplier::create($request->only('name','email','phone','status'));

        return redirect()->route('suppliers.index')->with('success', 'Supplier added successfully.');
    }

    // Show edit form
    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    // Update supplier
    public function update(Request $request, Supplier $supplier)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'phone' => 'nullable|string|max:20',
            'status' => 'required|in:active,inactive',
        ]);

        $supplier->update($request->only('name','email','phone','status'));

        return redirect()->route('suppliers.index')->with('success', 'Supplier updated successfully.');
    }

    // Delete supplier
    public function destroy(Supplier $supplier)
    {
        $supplier->delete();
        return back()->with('success', 'Supplier deleted successfully.');
    }

    // ===============================
    // ASSIGN SUPPLIER TO ORDER - FIXED VERSION
    // ===============================
    public function assignToOrder(Request $request, $orderId)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
        ]);

        try {
            $order = Order::findOrFail($orderId);

            // Load relationships
            $order->load(['user', 'orderItems.product']);

            // Update order with supplier and new status
            $order->update([
                'supplier_id' => $request->supplier_id,
                'status' => 'in process', // This should work now after migration
            ]);

            // Prepare success data
            $successData = [
                'message' => 'Supplier assigned successfully!',
                'username' => $order->user->username ?? 'User',
                'product_name' => $order->orderItems->isNotEmpty() 
                    ? $order->orderItems->pluck('product.name')->join(', ') 
                    : 'No products',
                'quantity' => $order->orderItems->sum('quantity'),
                'total_amount' => $order->total_amount
            ];

            return redirect()->back()->with('success', $successData);

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to assign supplier: ' . $e->getMessage());
        }
    }
}