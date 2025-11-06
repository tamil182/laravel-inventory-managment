<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\Product;
use App\Models\Register;
use App\Models\Contact;
use App\Models\Order;
use App\Models\AuditLog;
use App\Models\Supplier;
use App\Models\PurchaseOrder;
use App\Models\Order_item;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class InventController extends Controller
{
    // ==========================
    // AUTHENTICATION METHODS
    // ==========================

    /**
     * Show login page
     */
    public function login()
    {
        if (Auth::check()) {
            $user = Auth::user();
            return $this->redirectToDashboard($user);
        }
        return view('invent.login');
    }

    /**
     * Handle login form submission
     */
    public function loginStore(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Find user first
        $user = Register::where('email', $request->email)->first();
        
        if (!$user) {
            return back()->with('error', 'User with this email does not exist.');
        }

        // Manual password check
        if (Hash::check($request->password, $user->password)) {
            // Store user info in session
            session([
                'loginId' => $user->id,
                'role' => $user->role,
                'user_id' => $user->id,
                'username' => $user->username,
                'user_email' => $user->email
            ]);

            // Manually log the user in
            Auth::login($user);

             // Regenerate session for security
            $request->session()->regenerate();

            AuditLog::create([
                'register_id' => $user->id,
                'action' => 'User logged in',
                'ip_address' => $request->ip(),
            ]);

            // Redirect to appropriate dashboard
            return $this->redirectToDashboard($user);

        } else {
            return back()->with('error', 'Invalid password.');
        }
    }

    /**
     * Redirect to appropriate dashboard based on role
     */
    private function redirectToDashboard($user)
    {
        switch ($user->role) {
            case 'admin':
            case 'manager':
                return redirect()->route('admin.dashboard')->with('success', 'Welcome ' . ucfirst($user->role) . '!');
            case 'supplier':
                return redirect()->route('supplier.dashboard')->with('success', 'Welcome Supplier!');
            default:
                return redirect()->route('user.dashboard', ['userId' => Auth::id()])->with('success', 'Welcome!');
        }
    }

    /**
     * Show registration page
     */
    public function register()
    {
        return view('invent.register');
    }

    /**
     * Handle registration form submission
     */
    public function registerStore(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:registers,email',
            'password' => 'required|confirmed|min:8',
            'role' => 'required|in:admin,manager,supplier,user',
            'phone' => 'required_if:role,supplier|nullable|string|max:20',
            'company' => 'required_if:role,supplier|nullable|string|max:100',
            'address' => 'required_if:role,supplier|nullable|string|max:255',
        ]);

        $userData = [
            'username' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'phone' => $request->phone,
            'company' => $request->company,
            'address' => $request->address
        ];

        // Create user
        $user = Register::create($userData);

        // If user is supplier, create supplier record
        if ($request->role === 'supplier') {
            Supplier::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'company' => $request->company,
                'address' => $request->address,
                'status' => 'active',
            ]);
        }

        AuditLog::create([
            'register_id' => $user->id,
            'action' => 'User registered',
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('invent.login')
            ->with('success', 'Registration successful! Please login.')
            ->with('registered_role', $user->role);
    }

    /**
     * Handle logout
     */
    public function logout()
    {
        $user = Auth::user();

        AuditLog::create([
            'register_id' => $user ? $user->id : null,
            'action' => 'User logged out',
            'ip_address' => request()->ip(),
        ]);

        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
        
        return redirect()->route('invent.login')->with('success', 'Logged out successfully!');
    }

    // ==========================
    // BASIC PAGES
    // ==========================

    public function home()
    {
        return view('invent.home');
    }

    public function about()
    {
        return view('invent.about');
    }

    public function contact()
    {
        return view('invent.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required'
        ]);

        $contact = Contact::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject ?? 'General Inquiry',
            'message' => $request->message,
            'seen' => false
        ]);

        AuditLog::create([
            'register_id' => Auth::id() ?? null,
            'action' => "Submitted contact form (ID: {$contact->id})",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Contact form submitted successfully! We will get back to you soon.');
    }

    // ==========================
    // CART METHODS
    // ==========================

    public function addToCart(Request $request, $id)
    {
        $this->checkUserAccess();
        
        $product = Product::findOrFail($id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Sorry, this product is out of stock.');
        }

        $quantity = (int) $request->input('quantity', 1);
        if ($quantity < 1) $quantity = 1;

        if ($quantity > $product->stock) {
            return back()->with('error', "Only {$product->stock} units available in stock.");
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $newQuantity = $cart[$id]['quantity'] + $quantity;
            if ($newQuantity > $product->stock) {
                return back()->with('error', "Cannot add more than available stock. Available: {$product->stock}");
            }
            $cart[$id]['quantity'] = $newQuantity;
        } else {
            $cart[$id] = [
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $quantity,
                'image' => $this->getProductImage($product->name)
            ];
        }

        session(['cart' => $cart]);

        AuditLog::create([
            'register_id' => Auth::id(),
            'action' => "Added {$quantity} x {$product->name} to cart",
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', $product->name.' added to cart!');
    }

    public function removeFromCart($id)
    {
        $this->checkUserAccess();
        
        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $productName = $cart[$id]['name'];
            unset($cart[$id]);
            session(['cart' => $cart]);

            AuditLog::create([
                'register_id' => Auth::id(),
                'action' => "Removed {$productName} from cart",
                'ip_address' => request()->ip(),
            ]);
            
            return back()->with('success', 'Item removed from cart!');
        }
        
        return back()->with('error', 'Item not found in cart.');
    }

    public function showCart()
    {
        $this->checkUserAccess();
        
        $cart = session()->get('cart', []);
        $total = 0;
        
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        return view('invent.cart', compact('cart', 'total'));
    }

    public function confirmOrder(Request $request)
    {
        $this->checkUserAccess();

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return back()->with('error', 'Your cart is empty!');
        }

        try {
            DB::beginTransaction();

            $totalAmount = 0;
            $orderItems = [];
            $user = Register::find(Auth::id());

            foreach ($cart as $id => $item) {
                $product = Product::findOrFail($id);
                $quantity = (int) $item['quantity'];

                if ($product->stock < $quantity) {
                    throw new \Exception("{$product->name} has only {$product->stock} left in stock.");
                }

                $totalAmount += $product->price * $quantity;

                $orderItems[] = [
                    'product_id' => $product->id,
                    'quantity' => $quantity,
                    'price' => $product->price
                ];

                $product->decrement('stock', $quantity);
            }

            // FIX: Change 'pending' to 'unpaid' to match your ENUM values
            $order = Order::create([
                'register_id' => Auth::id(),
                'supplier_id' => null,
                'total_amount' => $totalAmount,
                'status' => 'confirmed',
                'payment_status' => 'unpaid', // CHANGED FROM 'pending' TO 'unpaid'
                'delivery_address' => $user->address ?? 'Default Address',
                'delivery_man_name' => null,
                'delivery_man_phone' => null,
            ]);

            // Create Order Items
            foreach ($orderItems as $item) {
                Order_item::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price']
                ]);
            }

            session()->forget('cart');

            AuditLog::create([
                'register_id' => Auth::id(),
                'action' => "Order placed successfully (Order ID: {$order->id})",
                'ip_address' => $request->ip(),
            ]);

            DB::commit();

            return redirect()->route('user.dashboard', ['userId' => Auth::id()])
                            ->with('success', 'Order placed successfully! Waiting for supplier assignment.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Order saving failed: '.$e->getMessage());
            return back()->with('error', 'Order failed: '.$e->getMessage());
        }
    }

    /**
     * User places single product order (confirmed status)
     */
    public function orderProduct(Request $request, $productId)
    {
        $this->checkUserAccess();
        
        $product = Product::findOrFail($productId);
        
        $request->validate([
            'quantity' => 'required|integer|min:1',
            'delivery_address' => 'required|string|min:10'
        ]);

        if ($product->stock < $request->quantity) {
            return back()->with('error', 'Insufficient stock available.');
        }

        try {
            DB::beginTransaction();

            // Create the order with confirmed status and delivery address
            $order = Order::create([
                'register_id' => Auth::id(),
                'supplier_id' => null,
                'total_amount' => $product->price * $request->quantity,
                'status' => Order::STATUS_CONFIRMED,
                'payment_status' => 'unpaid',
                'delivery_address' => $request->delivery_address, // Add this line
                'delivery_man_name' => null,
                'delivery_man_phone' => null,
            ]);

            // Use the correct model name - Order_item instead of OrderItem
            $orderItem = Order_item::create([
                'order_id' => $order->id,
                'product_id' => $productId,
                'quantity' => $request->quantity,
                'price' => $product->price
            ]);

            // Update product stock
            $product->decrement('stock', $request->quantity);

            // Update user address if requested
            if ($request->has('save_address') && $request->save_address) {
                $user = Register::find(Auth::id());
                $user->update([
                    'address' => $request->delivery_address
                ]);
            }

            DB::commit();

            AuditLog::create([
                'register_id' => Auth::id(),
                'action' => "Ordered {$request->quantity} x {$product->name} (Order ID: {$order->id})",
                'ip_address' => $request->ip(),
            ]);

            return redirect()->route('user.dashboard', ['userId' => Auth::id()])
                            ->with('success', 'Order placed successfully! Waiting for supplier assignment.');

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Order failed: ' . $e->getMessage());
            
            return back()->with('error', 'Failed to place order: ' . $e->getMessage());
        }
    }

    /**
     * Admin assigns supplier to order (assigned status)
     */
    public function assignSupplier(Request $request, Order $order)
    {
        $this->checkAdminManagerAccess();
        
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id'
        ]);

        $order->update([
            'supplier_id' => $request->supplier_id,
            'status' => Order::STATUS_ASSIGNED
        ]);

        AuditLog::create([
            'register_id' => Auth::id(),
            'action' => "Assigned supplier to order #{$order->id}",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Supplier assigned successfully! Order is now waiting for supplier confirmation.');
    }

    /**
     * Supplier confirms order (in process status)
     */
    public function confirmOrderBySupplier(Order $order)
    {
        $this->checkSupplierAccess($order);
        
        $order->update([
            'status' => Order::STATUS_IN_PROCESS
        ]);

        AuditLog::create([
            'register_id' => Auth::id(),
            'action' => "Supplier confirmed order #{$order->id}",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Order confirmed! Order is now in process.');
    }

    /**
     * Supplier marks order as sent (sent status)
     */
    public function markAsSentBySupplier(Order $order)
    {
        $this->checkSupplierAccess($order);
        
        $order->update([
            'status' => Order::STATUS_SENT
        ]);

        AuditLog::create([
            'register_id' => Auth::id(),
            'action' => "Supplier marked order #{$order->id} as sent",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Order marked as sent!');
    }

    /**
     * Admin marks order as delivered (delivered status)
     */
    public function markAsDelivered(Order $order)
    {
        $this->checkAdminManagerAccess();
        
        $order->update([
            'status' => Order::STATUS_DELIVERED
        ]);

        AuditLog::create([
            'register_id' => Auth::id(),
            'action' => "Marked order #{$order->id} as delivered",
            'ip_address' => request()->ip(),
        ]);

        return back()->with('success', 'Order marked as delivered!');
    }

    // ==========================
    // DASHBOARD METHODS
    // ==========================

    /**
     * User Dashboard - Show user's orders
     */
    public function userDashboard($userId)
    {
        $this->checkUserAccess();
        
        if (Auth::id() != $userId) {
            abort(403, 'Access denied.');
        }
        $user = Register::findOrFail($userId);

        $userOrders = Order::where('register_id', $userId)
                       ->with(['orderItems.product', 'supplier'])
                       ->orderBy('created_at', 'desc')
                       ->get();
        $products = Product::orderBy('created_at', 'desc')->get();
        

        return view('invent.user-dashboard', compact('userOrders', 'user', 'products'));
    }

   /**
     * Admin Dashboard - Show all orders for assignment
     */
    public function adminDashboard()
    {
        $this->checkAdminManagerAccess();
        
        try {
            // Get the authenticated user
            $user = Auth::user();
            
            // Get all products
            $products = Product::orderBy('created_at', 'desc')->get();
            
            // Orders waiting for supplier assignment (confirmed status)
            $pendingOrders = Order::where('status', Order::STATUS_CONFIRMED)
                                ->with(['user', 'orderItems.product'])
                                ->orderBy('created_at', 'desc')
                                ->get();

            // All orders for admin view
            $allOrders = Order::with(['user', 'supplier', 'orderItems.product'])
                            ->orderBy('created_at', 'desc')
                            ->get();

            $suppliers = Supplier::where('status', 'active')
            ->with('register') // eager load user info
            ->get();

            
            // Low stock alerts
            $lowStockAlerts = Product::where('stock', '<', 10)->get();
            
            // Unassigned orders (for the orders table)
            $unassignedOrders = Order::with(['user', 'supplier'])
                                    ->orderBy('created_at', 'desc')
                                    ->get();

            // For supplier role
            $assignedOrders = collect([]);

            // Get counts for stats
            $newOrdersCount = Order::where('status', Order::STATUS_CONFIRMED)->count();
            $supplierCount = Supplier::where('status', 'active')->count();
            
            // Get latest orders for dropdown
            $latestOrders = Order::with('user')->latest()->take(5)->get();

            // Pass all data to the view
            return view('invent.admin-dashboard', compact(
                'user', 
                'products',
                'pendingOrders', 
                'allOrders', 
                'suppliers',
                'lowStockAlerts',
                'unassignedOrders', 
                'assignedOrders',
                'newOrdersCount',
                'supplierCount',
                'latestOrders'
            ));

        } catch (\Exception $e) {
            // Log the error and return a simple error page
            Log::error('Admin Dashboard Error: ' . $e->getMessage());
            
            return back()->with('error', 'Failed to load dashboard: ' . $e->getMessage());
        }
    }

        /**
         * Supplier Dashboard - Show assigned orders
         */
    public function supplierDashboard()
    {
        $this->checkSupplierAccess();

        // Get the authenticated user
        $user = Register::find(Auth::id());
        if (!$user) {
            return redirect()->route('invent.login')->with('error', 'Please login first.');
        }

        // Find the supplier profile linked to this user
        $supplier = Supplier::where('email', $user->email)->first();

        if (!$supplier) {
            $supplier = Supplier::where('name', $user->username)->first();
            if (!$supplier) {
                return redirect()->back()->with('error', 'Supplier profile not found. Please contact administrator.');
            }
        }

        // Fetch supplier’s orders grouped by status
        $assignedOrders = Order::where('supplier_id', $supplier->id)
            ->whereIn('status', [
                    Order::STATUS_ASSIGNED,
                    Order::STATUS_IN_PROCESS,
                    Order::STATUS_SENT,
                ])
            ->with(['user', 'orderItems.product'])
            ->orderByDesc('created_at')
            ->get();

        $inProcessOrders = Order::where('supplier_id', $supplier->id)
            ->where('status', 'in process')
            ->with(['user', 'orderItems.product'])
            ->orderByDesc('created_at')
            ->get();

        $sentOrders = Order::where('supplier_id', $supplier->id)
            ->where('status', 'sent')
            ->with(['user', 'orderItems.product'])
            ->orderByDesc('created_at')
            ->get();

        // Compute counts for dashboard stats
        $assignedCount = $assignedOrders->count();
        $inProcessCount = $inProcessOrders->count();
        $sentCount = $sentOrders->count();

        // Render supplier dashboard view
        return view('invent.supplier-dashboard', [
            'user' => $user,
            'supplierInfo' => $supplier,
            'assignedOrders' => $assignedOrders,
            'inProcessOrders' => $inProcessOrders,
            'sentOrders' => $sentOrders,
            'assignedCount' => $assignedCount,
            'inProcessCount' => $inProcessCount,
            'sentCount' => $sentCount,
        ]);

        
    }


    // ==========================
    // STOCK MANAGEMENT METHODS
    // ==========================

    public function stockForm($id)
    {
        $this->checkAdminManagerAccess();
        
        // Redirect to the ProductController's addStock method
        return redirect()->route('invent.product.stock', ['id' => $id]);
    }

    public function stockUpdate(Request $request, $id)
    {
        $this->checkAdminManagerAccess();
        
        // Redirect to the ProductController's storeStock method
        return redirect()->route('invent.product.updateStock', ['id' => $id])->withInput();
    }

    // ==========================
    // PURCHASE ORDER METHODS
    // ==========================

    public function showAssignSupplier($id)
    {
        $this->checkAdminManagerAccess();
        
        $purchaseOrder = PurchaseOrder::findOrFail($id);
        $suppliers = Supplier::where('status', 'active')->get();
        
        return view('purchase_orders.assign_supplier', compact('purchaseOrder', 'suppliers'));
    }

    public function assignSupplierToPurchaseOrder(Request $request, $id)
    {
        $this->checkAdminManagerAccess();
        
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id'
        ]);

        $purchaseOrder = PurchaseOrder::findOrFail($id);
        $purchaseOrder->update([
            'supplier_id' => $request->supplier_id,
            'status' => 'assigned'
        ]);

        AuditLog::create([
            'register_id' => Auth::id(),
            'action' => "Assigned supplier to purchase order #{$purchaseOrder->id}",
            'ip_address' => request()->ip(),
        ]);

        return redirect()->route('purchase-orders.index')->with('success', 'Supplier assigned successfully!');
    }

    // ==========================
    // PASSWORD RESET
    // ==========================

    public function resetPassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|confirmed|min:8',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        AuditLog::create([
            'register_id' => $user->id,
            'action' => 'Password changed',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Password changed successfully!');
    }

    // ==========================
    // HELPER METHODS
    // ==========================

    private function checkUserAccess()
    {
        if (!Auth::check()) {
            return redirect()->route('invent.login')->with('error', 'Please login first.');
        }
        return true;
    }

    private function checkAdminManagerAccess()
    {
        if (!Auth::check()) {
            return redirect()->route('invent.login')->with('error', 'Please login first.');
        }
        
        $role = Auth::user()->role;
        if (!in_array($role, ['admin', 'manager'])) {
            abort(403, 'Access denied. Admin/Manager role required.');
        }
        return true;
    }

   private function checkSupplierAccess(Order $order = null)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('invent.login')->with('error', 'Please login first.');
        }
        
        if ($user->role !== 'supplier') {
            abort(403, 'Access denied. Supplier role required.');
        }

        // If checking specific order, verify this supplier owns it
        if ($order && $order->supplier_id) {
            $supplier = Supplier::where('email', $user->email)->first();
            if (!$supplier || $order->supplier_id !== $supplier->id) {
                abort(403, 'Access denied. This order is not assigned to you.');
            }
        }
        
        return true;
    }

    private function checkAdminAccess()
    {
        if (!Auth::check()) {
            return redirect()->route('invent.login')->with('error', 'Please login first.');
        }
        
        if (Auth::user()->role != 'admin') {
            abort(403, 'Access denied. Admin role required.');
        }
        return true;
    }

    private function getProductImage($productName)
    {
        $imageMap = [
            'Laptop' => 'laptop.jpeg',
            'Mobile' => 'iphone.webp',
            'Mouse' => 'mouse.jpeg',
            'Keyboard' => 'keyboard.jpeg',
            'Headphones' => 'headphone.webp',
            'Pens' => 'pen.webp'
        ];
        
        return $imageMap[$productName] ?? 'default.jpg';
    }
}