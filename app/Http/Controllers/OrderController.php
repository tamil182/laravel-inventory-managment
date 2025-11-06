<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Register;
use App\Models\StockAlert;
use App\Models\Supplier;
use App\Helpers\AuditHelper;

class OrderController extends Controller
{
    // ============================
    // USER ORDER FUNCTIONS
    // ============================

    // Confirm payment
    public function confirmPayment($id)
    {
        $order = Order::findOrFail($id);

        $order->update([
            'payment_status' => 'paid',
            'status' => 'confirmed',
        ]);

        AuditHelper::log("Confirmed payment for order ID: {$order->id}, total: {$order->total_amount}");

        return redirect()->route('orders.show', $id)
            ->with('success', '✅ Payment successful! Your order is now confirmed.');
    }

    // ============================
    // ADMIN ORDER FUNCTIONS
    // ============================

    // Show all orders for admin
    public function showOrders()
    {
        $orders = Order::with(['user', 'orderItems.product'])->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    // View individual order for admin
    public function viewOrder($id)
    {
        $order = Order::with(['user', 'orderItems.product'])->findOrFail($id);
        return view('admin.orders.view', compact('order'));
    }

    // ============================
    // SUPPLIER ASSIGNMENT FUNCTION
    // ============================

    public function assignSupplier(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);
        $supplier = Supplier::findOrFail($request->supplier_id);

        // Update order with supplier and change status to 'in process'
        $order->update([
            'supplier_id' => $request->supplier_id,
            'status' => 'in process', // This is the key fix - update status
            'delivery_man_name' => $request->delivery_man_name, // Dynamic from form
            'delivery_man_phone' => $request->delivery_man_phone, // Dynamic from form
        ]);

        AuditHelper::log("Assigned supplier {$supplier->name} to order ID: {$order->id}");

        return redirect()->back()->with('success', 'Supplier assigned successfully and order is now in process!');
    }

     // Update delivery information
    public function updateDeliveryInfo(Request $request, $orderId)
    {
        $order = Order::findOrFail($orderId);

        $request->validate([
            'delivery_man_name' => 'required|string|max:255',
            'delivery_man_phone' => 'required|string|max:20',
        ]);

        $order->update([
            'delivery_man_name' => $request->delivery_man_name,
            'delivery_man_phone' => $request->delivery_man_phone,
        ]);

        AuditHelper::log("Updated delivery info for order ID: {$order->id}");

        return redirect()->back()->with('success', 'Delivery information updated successfully!');
    }
}