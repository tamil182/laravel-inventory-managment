<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Register;
use App\Models\Product;
use App\Models\Order;
use App\Models\Supplier;
use App\Models\Contact;

class DashboardController extends Controller
{
    public function userDashboard($userId)
    {
        try {
            if (!session()->has('loginId')) {
                return redirect()->route('invent.login')->with('error', 'Please login first.');
            }

            $loggedInUserId = session('loginId');
            
            if ($loggedInUserId != $userId) {
                abort(403, 'Unauthorized access to user dashboard.');
            }

            $user = Register::findOrFail($userId);

            $validRoles = ['admin', 'manager', 'supplier', 'user'];
            if (!in_array($user->role, $validRoles)) {
                $user->role = 'user';
                $user->save();
            }

            session([
                'role' => $user->role,
                'user_id' => $user->id,
                'username' => $user->username,
                'user_email' => $user->email
            ]);

            $data = [
                'user' => $user,
                'products' => collect([]),
                'suppliers' => collect([]),
                'unassignedOrders' => collect([]),
                'assignedOrders' => collect([]),
                'lowStockAlerts' => collect([]),
                'search' => request()->get('search', '')
            ];

            // ADMIN DASHBOARD
            if (in_array($user->role, ['admin', 'manager'])) {
                $data['products'] = Product::when($data['search'], function ($query, $search) {
                    return $query->where('name', 'like', "%{$search}%");
                })->get();
                
                $supplierUsers = Register::where('role', 'supplier')->get();
                $data['suppliers'] = Supplier::whereIn('email', $supplierUsers->pluck('email'))
                    ->where('status', 'active')
                    ->get();
                
                // FIX: Show ALL orders regardless of status
                $data['unassignedOrders'] = Order::with(['user', 'supplier'])->latest()->get();
                
                $data['allOrders'] = Order::with(['user', 'supplier'])->latest()->get();
                
                $data['lowStockAlerts'] = Product::where('stock', '<', 5)->get();
                
                $data['latestMessages'] = Contact::latest()->take(5)->get();
                $data['unreadMessagesCount'] = Contact::where('seen', false)->count();
                $data['confirmedOrdersCount'] = Order::count();
                $data['recentOrders'] = Order::with('user')->latest()->take(5)->get();
            }
            // SUPPLIER DASHBOARD
            elseif ($user->role === 'supplier') {
                $supplier = Supplier::where('email', $user->email)->first();
                
                if ($supplier) {
                    $data['assignedOrders'] = Order::where('supplier_id', $supplier->id)
                        ->with(['user', 'supplier'])
                        ->latest()
                        ->get();
                    
                    $data['pendingOrdersCount'] = Order::where('supplier_id', $supplier->id)
                        ->where('status', 'in process')
                        ->count();
                    $data['completedOrdersCount'] = Order::where('supplier_id', $supplier->id)
                        ->where('status', 'completed')
                        ->count();
                    $data['totalAssignedOrders'] = Order::where('supplier_id', $supplier->id)->count();
                    
                    $data['supplierInfo'] = $supplier;
                } else {
                    $data['assignedOrders'] = collect([]);
                    $data['pendingOrdersCount'] = 0;
                    $data['completedOrdersCount'] = 0;
                    $data['totalAssignedOrders'] = 0;
                }
            }
            // USER DASHBOARD
            elseif ($user->role === 'user') {
                $data['products'] = Product::when($data['search'], function ($query, $search) {
                    return $query->where('name', 'like', "%{$search}%");
                })->where('stock', '>', 0)->get();
                
                $data['userOrders'] = Order::where('register_id', $user->id)
                    ->with(['supplier'])
                    ->latest()
                    ->get();
                    
                $data['cartCount'] = session('cart') ? count(session('cart')) : 0;
            }

            if ($user->role === 'user') {
                return view('invent.user-dashboard', $data);
            } elseif ($user->role === 'supplier') {
                return view('invent.supplier-dashboard', $data);
            } else {
                return view('invent.admin-dashboard', $data);
            }

        } catch (\Exception $e) {
            \Log::error('Dashboard error: ' . $e->getMessage());
            return redirect()->route('invent.login')->with('error', 'Unable to load dashboard. Please login again.');
        }
    }

    public function dashboard()
    {
        if (!session()->has('loginId')) {
            return redirect()->route('invent.login')->with('error', 'Please login to access dashboard.');
        }

        $userId = session('loginId');
        return $this->userDashboard($userId);
    }
}