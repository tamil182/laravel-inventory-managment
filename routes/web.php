<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\AdminEmailController;
use App\Http\Controllers\DashboardController;

// ==========================
// Authentication Routes
// ==========================
Route::get('/login', [InventController::class, 'login'])->name('invent.login');
Route::post('/login', [InventController::class, 'loginStore'])->name('invent.login.store');
Route::get('/register', [InventController::class, 'register'])->name('invent.register');
Route::post('/register', [InventController::class, 'registerStore'])->name('invent.register.store');
Route::post('/logout', [InventController::class, 'logout'])->name('invent.logout');

// ==========================
// Dashboards
// ==========================
Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
Route::get('/invent/dashboard', [DashboardController::class, 'dashboard'])->name('invent.dashboard');
Route::get('/user/dashboard/{userId}', [InventController::class, 'userDashboard'])->name('user.dashboard');
Route::get('/admin/dashboard', [InventController::class, 'adminDashboard'])->name('admin.dashboard');
Route::get('/supplier/dashboard', [InventController::class, 'supplierDashboard'])->name('supplier.dashboard');

// ==========================
// Home Redirect
// ==========================
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('invent.login');
});

// ==========================
// About & Contact
// ==========================
Route::get('/about', [InventController::class, 'about'])->name('invent.about');

// Contact (User Side)
Route::get('/contact', [ContactController::class, 'show'])->name('invent.contact');
Route::post('/contact/submit', [ContactController::class, 'submit'])->name('invent.contact.submit');

// Manager Contact
Route::prefix('manager')->group(function () {
    Route::get('/messages', [ContactController::class, 'managerMessages'])->name('manager.contact.messages');
    Route::post('/messages/forward/{id}', [ContactController::class, 'forwardToAdmin'])->name('manager.contact.forward');
});

// Admin Contact
Route::prefix('admin')->group(function () {
    Route::get('/messages', [ContactController::class, 'adminMessages'])->name('admin.contact.messages');
    Route::get('/messages/{id}', [ContactController::class, 'viewMessage'])->name('admin.contact.view');
    Route::delete('/messages/delete/{id}', [ContactController::class, 'deleteMessage'])->name('admin.contact.delete');
    Route::post('/messages/{id}/mark-read', [ContactController::class, 'markAsRead'])->name('admin.contact.mark-read');
    Route::post('/send-message', [ContactController::class, 'sendToUser'])->name('admin.send.message');
});

// ==========================
// Product Routes
// ==========================
Route::get('/products', [ProductController::class, 'index'])->name('invent.product.index');
Route::get('/product/create', [ProductController::class, 'create'])->name('invent.product.create');
Route::post('/product/store', [ProductController::class, 'store'])->name('invent.product.store');
Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('invent.product.edit');
Route::post('/product/{id}/update', [ProductController::class, 'update'])->name('invent.product.update');
Route::get('/product/{id}/add-stock', [ProductController::class, 'addStock'])->name('invent.product.stock');
Route::post('/product/{id}/update-stock', [ProductController::class, 'storeStock'])->name('invent.product.updateStock');
Route::delete('/product/{id}/delete', [ProductController::class, 'destroy'])->name('invent.product.delete');

// ==========================
// Cart Routes (Handled by InventController)
// ==========================
Route::post('/cart/add/{id}', [InventController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [InventController::class, 'showCart'])->name('cart.show');
Route::get('/cart/remove/{id}', [InventController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/confirm', [InventController::class, 'confirmOrder'])->name('cart.confirm');

// ==========================
// Order Routes
// ==========================
Route::post('/product/{productId}/order', [InventController::class, 'orderProduct'])->name('product.order');
Route::post('/orders/{order}/mark-delivered', [InventController::class, 'markAsDelivered'])->name('orders.markDelivered');
Route::post('/orders/{order}/mark-sent', [InventController::class, 'markAsSentBySupplier'])->name('orders.mark-sent');

// Admin order management (OrderController)
Route::prefix('admin')->group(function () {
    Route::get('/orders', [OrderController::class, 'showOrders'])->name('admin.orders');
    Route::get('/orders/{id}', [OrderController::class, 'viewOrder'])->name('admin.orders.view');
    Route::post('/orders/{order}/assign-supplier', [OrderController::class, 'assignSupplier'])->name('order.assign.supplier');
    Route::post('/orders/{order}/update-delivery', [OrderController::class, 'updateDeliveryInfo'])->name('orders.updateDeliveryInfo');
});

// ==========================
// Suppliers & Purchase Orders
// ==========================
Route::resource('suppliers', SupplierController::class);
Route::resource('purchase-orders', PurchaseOrderController::class);
Route::get('purchase-orders/pdf/{id}', [PurchaseOrderController::class, 'downloadPDF'])->name('purchase_orders.pdf');

Route::get('/purchase-orders/{id}/assign-supplier', [InventController::class, 'showAssignSupplier'])->name('purchaseOrders.showAssignSupplier');
Route::post('/purchase-orders/{id}/assign-supplier', [InventController::class, 'assignSupplierToPurchaseOrder'])->name('purchaseOrders.assignSupplier');

// ==========================
// Returns
// ==========================
Route::post('returns', [ReturnController::class, 'store'])->name('returns.store');

// ==========================
// Admin Email
// ==========================
Route::get('/admin/email', [AdminEmailController::class, 'showEmailForm'])->name('admin.email.composer');
Route::post('/admin/send-email', [AdminEmailController::class, 'sendEmail'])->name('admin.email.send');

// ==========================
// Password Reset
// ==========================
Route::post('/reset-password', [InventController::class, 'resetPassword'])->name('password.update.direct');

// ==========================
// Fallback
// ==========================
Route::fallback(function () {
    return redirect()->route('invent.login')->with('error', 'Page not found.');
});
