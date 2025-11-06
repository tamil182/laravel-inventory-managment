<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - {{ Auth::user()->username ?? 'Admin' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
            --secondary-gradient: linear-gradient(135deg, #ff7e5f, #feb47b);
            --success-gradient: linear-gradient(135deg, #20c997, #198754);
            --warning-gradient: linear-gradient(135deg, #ffc107, #fd7e14);
            --danger-gradient: linear-gradient(135deg, #dc3545, #e83e8c);
            --info-gradient: linear-gradient(135deg, #0dcaf0, #17a2b8);
            --supplier-gradient: linear-gradient(135deg, #6f42c1, #e83e8c);
            --light-bg: #f8f9fa;
            --card-shadow: 0 4px 12px rgba(0,0,0,0.08);
            --hover-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--light-bg);
            min-height: 100vh;
            margin: 0;
            line-height: 1.5;
        }
        
        .navbar {
            background: var(--primary-gradient);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            padding: 0.8rem 0;
            position: sticky;
            top: 0;
            z-index: 1020;
        }
        
        .supplier-navbar {
            background: var(--supplier-gradient);
        }
        
        .manager-navbar {
            background: var(--info-gradient);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .container-fluid {
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
        
        .alert {
            border-radius: 12px;
            padding: 1rem 1.25rem;
            font-weight: 500;
            box-shadow: var(--card-shadow);
            border: none;
        }
        
        .card {
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--card-shadow);
            transition: all 0.3s ease;
            background: #fff;
            border: none;
            margin-bottom: 1.5rem;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .card-header {
            font-weight: 600;
            letter-spacing: 0.3px;
            background: var(--primary-gradient);
            color: #fff;
            font-size: 1.1rem;
            padding: 1rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .supplier-card-header {
            background: var(--supplier-gradient);
        }
        
        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0.5rem 1.25rem;
        }
        
        .btn-primary {
            background: var(--primary-gradient);
        }
        
        .btn-success {
            background: var(--success-gradient);
        }
        
        .btn-info {
            background: var(--info-gradient);
        }
        
        .btn-warning {
            background: var(--warning-gradient);
        }
        
        .btn-danger {
            background: var(--danger-gradient);
        }
        
        .btn-supplier {
            background: var(--supplier-gradient);
        }
        
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: var(--card-shadow);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
            height: 100%;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }
        
        .stat-icon {
            width: 54px;
            height: 54px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            flex-shrink: 0;
        }
        
        .supplier-stat-icon {
            background: var(--supplier-gradient);
        }
        
        .stat-content {
            flex: 1;
        }
        
        .stat-number {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0;
            line-height: 1;
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: #6c757d;
            margin: 0;
        }
        
        .search-container {
            background: white;
            border-radius: 12px;
            padding: 1.25rem;
            box-shadow: var(--card-shadow);
            margin-bottom: 1.5rem;
        }
        
        .action-buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        
        .section-title {
            font-weight: 600;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid #e9ecef;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 1.25rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 3.5rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        
        .table {
            border-radius: 12px;
            overflow: hidden;
        }
        
        .table thead {
            background: var(--primary-gradient);
            color: white;
        }
        
        .supplier-table thead {
            background: var(--supplier-gradient);
        }
        
        .table tbody tr {
            transition: background-color 0.2s ease;
        }
        
        .table tbody tr:hover {
            background-color: rgba(13,110,253,0.05);
        }
        
        .stock-alert-item {
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        
        .stock-alert-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        .role-badge {
            font-size: 0.7rem;
            padding: 0.25rem 0.5rem;
            border-radius: 50px;
        }
        
        .supplier-orders {
            border-left: 4px solid #6f42c1;
        }

        /* Admin Animation Styles */
        .admin-animation {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .admin-animation-content {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
            max-width: 450px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .spinner {
            width: 70px;
            height: 70px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #0d6efd;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1.5rem;
        }

        .supplier-spinner {
            border-top: 4px solid #6f42c1;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Mobile-first responsive improvements */
        @media (max-width: 768px) {
            .navbar-brand {
                font-size: 1.25rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.85rem;
            }
            
            .stat-card {
                padding: 1rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .container-fluid {
                padding-left: 1rem;
                padding-right: 1rem;
            }
            
            .table-responsive {
                font-size: 0.875rem;
            }
            
            .action-buttons {
                justify-content: center;
            }
            
            .dropdown-menu {
                width: 100% !important;
                max-width: 100%;
            }
        }
        
        @media (max-width: 576px) {
            .navbar .d-flex {
                flex-direction: column;
                gap: 0.5rem;
                align-items: flex-start !important;
            }
            
            .navbar-brand {
                margin: 0.5rem 0;
            }
            
            .stat-card {
                flex-direction: column;
                text-align: center;
            }
            
            .table td, .table th {
                padding: 0.5rem;
            }
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 10px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }
        
        /* Focus states for accessibility */
        .btn:focus, .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.25);
        }
        
        /* Status badges */
        .badge {
            font-weight: 500;
            padding: 0.35em 0.65em;
        }
        
        /* Improved dropdowns */
        .dropdown-menu {
            border-radius: 12px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            border: none;
            padding: 0.5rem;
        }
        
        .dropdown-item {
            border-radius: 8px;
            padding: 0.5rem 0.75rem;
            margin-bottom: 2px;
        }
        
        .dropdown-item:active {
            background-color: #e9ecef;
            color: #000;
        }
        
        /* Loading states */
        .loading {
            opacity: 0.7;
            pointer-events: none;
        }
        
        /* Print styles */
        @media print {
            .navbar, .btn, .action-buttons, .admin-animation {
                display: none !important;
            }
            
            .card {
                box-shadow: none;
                border: 1px solid #ddd;
            }
        }
    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-dark py-3 @if(session('role') == 'supplier') supplier-navbar @elseif(session('role') == 'manager') manager-navbar @endif">
    <div class="container-fluid d-flex align-items-center justify-content-between flex-wrap">
        {{-- LEFT LINKS --}}
        <div class="d-flex align-items-center flex-wrap">
            @if(session('role') == 'manager')
                <button class="btn btn-outline-light btn-sm me-2 mb-1" id="managerUserView">
                    <i class="bi bi-person me-1"></i> User View
                </button>
                <button class="btn btn-outline-light btn-sm mb-1" id="managerAdminView">
                    <i class="bi bi-gear me-1"></i> Admin View
                </button>
            @endif
            
            @if(session('role') == 'supplier')
                <span class="badge bg-light text-dark role-badge me-2 mb-1">
                    <i class="bi bi-truck me-1"></i> SUPPLIER
                </span>
            @endif
        </div>

        {{-- CENTER TITLE --}}
        <span class="navbar-brand mx-auto mb-0 h1 my-2">
            <i class="bi bi-box-seam"></i> 
            @if(session('role') == 'supplier')
                Supplier Dashboard
            @elseif(session('role') == 'manager')
                Manager Dashboard
            @else
                Admin Dashboard
            @endif
            <span class="badge bg-light text-dark ms-2">
                {{ ucfirst(session('role')) }}
            </span>
        </span>

        {{-- RIGHT ICONS + LOGOUT --}}
        <div class="d-flex align-items-center flex-wrap">
            @php
                try {
                    $newOrdersCount = \App\Models\Order::where('status','confirmed')->count();
                    $latestOrders = \App\Models\Order::with('user')->latest()->take(5)->get();
                    
                    // For supplier, only show their assigned orders
                    if(session('role') == 'supplier') {
                        $supplierId = auth()->user()->id;
                        $newOrdersCount = \App\Models\Order::where('supplier_id', $supplierId)
                            ->where('status','confirmed')->count();
                        $latestOrders = \App\Models\Order::with('user')
                            ->where('supplier_id', $supplierId)
                            ->latest()->take(5)->get();
                    }
                    
                    $supplierCount = \App\Models\Supplier::count();
                    $unreadMessagesCount = isset($unreadMessagesCount) ? $unreadMessagesCount : 0;
                    $latestMessages = isset($latestMessages) ? $latestMessages : collect([]);
                } catch (Exception $e) {
                    $newOrdersCount = 0;
                    $latestOrders = collect([]);
                    $supplierCount = 0;
                    $unreadMessagesCount = 0;
                    $latestMessages = collect([]);
                }
            @endphp

            {{-- Email Button - Only for Admin --}}
            @if(session('role') == 'admin')
            <a href="{{ route('admin.email.composer') }}" class="btn btn-info btn-sm me-2 mb-1">
                <i class="bi bi-envelope-plus me-1"></i> Send Email
            </a>
            @endif

            {{-- Suppliers Count - Only for Admin/Manager --}}
            @if(in_array(session('role'), ['admin', 'manager']))
            <div class="me-2 mb-1 text-white d-flex align-items-center">
                <i class="bi bi-truck me-1"></i> <span class="d-none d-sm-inline">Suppliers:</span> <strong class="ms-1">{{ $supplierCount }}</strong>
            </div>
            @endif

            {{-- Orders Dropdown --}}
            <div class="dropdown me-2 mb-1">
                <a class="text-white position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-bag-check fs-5"></i>
                    @if($newOrdersCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $newOrdersCount }}</span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li class="dropdown-header fw-bold px-3 pt-2 pb-1">
                        <i class="bi bi-clock-history me-2"></i> 
                        @if(session('role') == 'supplier')
                            My Recent Orders
                        @else
                            Recent Orders
                        @endif
                    </li>
                    @forelse($latestOrders as $order)
                        <li><a href="{{ route('admin.orders.view',$order->id) }}" class="dropdown-item d-flex justify-content-between align-items-start">
                            <div class="me-3">
                                <div class="fw-semibold">{{ $order->user?->username ?? 'User' }}</div>
                                <small class="text-muted">{{ $order->created_at->diffForHumans() }}</small>
                            </div>
                            <span class="text-primary fw-bold">₹{{ number_format($order->total_amount,2) }}</span>
                        </a></li>
                        @if(!$loop->last)
                        <li><hr class="dropdown-divider my-1"></li>
                        @endif
                    @empty
                        <li class="dropdown-item text-center text-muted py-2">
                            <i class="bi bi-inbox me-2"></i> No recent orders
                        </li>
                    @endforelse
                    <li><a href="{{ route('admin.orders') }}" class="dropdown-item text-center text-primary fw-bold mt-1">
                        <i class="bi bi-eye me-1"></i> View All Orders
                    </a></li>
                </ul>
            </div>

            {{-- Messages Dropdown - Only for Admin/Manager --}}
            @if(in_array(session('role'), ['admin', 'manager']))
            <div class="dropdown me-2 mb-1">
                <a class="text-white position-relative" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-envelope-fill fs-5"></i>
                    @if($unreadMessagesCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">{{ $unreadMessagesCount }}</span>
                    @endif
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li class="dropdown-header fw-bold px-3 pt-2 pb-1">
                        <i class="bi bi-chat-left-text me-2"></i> 
                        Messages
                    </li>
                    
                    @forelse($latestMessages->take(3) as $msg)
                        <li>
                            <a href="#" class="dropdown-item {{ $msg->seen ? '' : 'fw-semibold' }}">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1 me-2">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="{{ $msg->seen ? '' : 'text-primary' }}">{{ Str::limit($msg->name, 15) }}</span>
                                            @if(!$msg->seen)
                                                <span class="badge bg-primary ms-2">New</span>
                                            @endif
                                        </div>
                                        <small class="text-muted d-block">{{ Str::limit($msg->subject ?? 'No Subject', 25) }}</small>
                                        <small class="text-muted d-block">{{ Str::limit($msg->message, 30) }}</small>
                                    </div>
                                </div>
                            </a>
                        </li>
                        @if(!$loop->last)
                        <li><hr class="dropdown-divider my-1"></li>
                        @endif
                    @empty
                        <li class="dropdown-item text-center text-muted py-2">
                            <i class="bi bi-envelope me-2"></i> No messages
                        </li>
                    @endforelse
                    
                    <li>
                        <div class="dropdown-footer text-center p-2">
                            <a href="{{ route('admin.contact.messages') }}" class="btn btn-primary btn-sm">
                                <i class="bi bi-eye me-1"></i> View All Messages
                            </a>
                        </div>
                    </li>
                </ul>
            </div>
            @endif

            {{-- Logout --}}
            <form action="{{ route('invent.logout') }}" method="POST" class="d-inline mb-1">
                @csrf
                @method('POST')
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

{{-- SUCCESS ALERT --}}
@if(session('success'))
<div class="container mt-3">
    <div class="alert alert-success rounded p-3 mb-4">
        @if(is_array(session('success')))
            @php $success = session('success'); @endphp
            <h5 class="d-flex align-items-center"><i class="bi bi-check-circle me-2"></i> {{ $success['message'] ?? '' }}</h5>
            <div class="row mt-3">
                <div class="col-md-3 col-6 mb-2"><strong>Username:</strong> {{ $success['username'] ?? '' }}</div>
                <div class="col-md-3 col-6 mb-2"><strong>Product:</strong> {{ $success['product_name'] ?? '' }}</div>
                <div class="col-md-3 col-6 mb-2"><strong>Quantity:</strong> {{ $success['quantity'] ?? '' }}</div>
                <div class="col-md-3 col-6 mb-2"><strong>Total Amount:</strong> ₹{{ number_format($success['total_amount']??0,2) }}</div>
            </div>
        @else
            <h5 class="d-flex align-items-center"><i class="bi bi-check-circle me-2"></i> {{ session('success') }}</h5>
        @endif
    </div>
</div>
@endif

{{-- LOW STOCK ALERT -- Only for Admin/Manager --}}
@if(in_array(session('role'), ['admin', 'manager']) && isset($lowStockAlerts) && $lowStockAlerts->count() > 0)
<div class="container mt-3">
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-danger text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 d-flex align-items-center">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Low Stock Alerts
            </h5>
            <span class="badge bg-light text-danger">
                {{ $lowStockAlerts->count() }} Alerts
            </span>
        </div>
        <div class="card-body">
            <div class="row g-2">
                @foreach($lowStockAlerts as $product)
                <div class="col-md-6 col-lg-4">
                    <div class="stock-alert-item p-3 bg-light border border-danger rounded">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="text-danger">{{ $product->name }}</strong>
                                <br>
                                <small class="text-muted">Only {{ $product->stock }} units left</small>
                            </div>
                            <a href="{{ route('invent.product.stock.form', $product->id) }}" 
                               class="btn btn-danger btn-sm" 
                               title="Restock">
                                <i class="bi bi-plus-circle"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<div class="container mt-3">
    {{-- SEARCH BAR -- Only for Admin/Manager --}}
    @if(in_array(session('role'), ['admin', 'manager']))
    <div class="search-container">
        <div class="d-flex justify-content-between align-items-center flex-column flex-md-row">
            <h3 class="mb-3 mb-md-0 d-flex align-items-center"><i class="bi bi-grid-3x3-gap me-2"></i> Product Inventory</h3>
           <form action="{{ route('user.dashboard', ['userId' => Auth::id()]) }}" method="GET" class="d-flex w-100 w-md-auto">
                <input type="text" name="search" class="form-control me-2" placeholder="Search product..." value="{{ $search ?? '' }}">
                <button class="btn btn-primary">
                    <i class="bi bi-search me-1"></i> <span class="d-none d-sm-inline">Search</span>
                </button>
            </form>
        </div>
    </div>
    @endif

    {{-- ADD PRODUCT BUTTON (Admin Only) --}}
    @if(session('role') == 'admin')
        <div class="action-buttons">
            <a href="{{ route('invent.product.create') }}" class="btn btn-success">
                <i class="bi bi-plus-circle me-1"></i> Add New Product
            </a>
        </div>
    @endif

    {{-- STATS CARDS -- Different stats based on role --}}
    <div class="row mb-4">

        {{-- ✅ ADMIN & MANAGER STATS --}}
        @if(in_array(session('role'), ['admin', 'manager']))
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--primary-gradient);">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $products->count() ?? 0 }}</h3>
                        <p class="stat-label mb-0">Total Products</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--info-gradient);">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $supplierCount ?? 0 }}</h3>
                        <p class="stat-label mb-0">Active Suppliers</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--warning-gradient);">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $unassignedOrders->where('status', 'confirmed')->count() ?? 0 }}</h3>
                        <p class="stat-label mb-0">Pending Orders</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--success-gradient);">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $unassignedOrders->count() ?? 0 }}</h3>
                        <p class="stat-label mb-0">Total Orders</p>
                    </div>
                </div>
            </div>

        {{-- ✅ SUPPLIER STATS --}}
        @elseif(session('role') == 'supplier')
            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--primary-gradient);">
                        <i class="bi bi-list-check"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $assignedCount ?? 0 }}</h3>
                        <p class="stat-label mb-0">Total Assigned</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--info-gradient);">
                        <i class="bi bi-clock"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $inProcessCount ?? 0 }}</h3>
                        <p class="stat-label mb-0">Pending Orders</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: var(--success-gradient);">
                        <i class="bi bi-check-circle"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $sentCount ?? 0 }}</h3>
                        <p class="stat-label mb-0">Completed</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-6 mb-3">
                <div class="stat-card">
                    <div class="stat-icon" style="background: #6c757d;">
                        <i class="bi bi-building"></i>
                    </div>
                    <div class="stat-content">
                        <h3 class="stat-number mb-0">{{ $supplierInfo->company ?? 'N/A' }}</h3>
                        <p class="stat-label mb-0">Company</p>
                    </div>
                </div>
            </div>
        @endif
    </div>


    {{-- PRODUCTS TABLE - Only for Admin/Manager --}}
    @if(in_array(session('role'), ['admin', 'manager']) && $products->count() > 0)
    <div class="table-responsive mb-4">
        <h5 class="section-title">
            <i class="bi bi-box-seam"></i> Products
        </h5>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th><th>Name</th><th>Category</th><th>Description</th>
                    <th>Price (₹)</th><th>Stock</th><th>Total Cost (₹)</th><th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $index=>$product)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>
                        <div class="d-flex align-items-center">
                            @php
                                $imageMap=['Laptop'=>'laptop.jpeg','Mobile'=>'iphone.webp','Mouse'=>'mouse.jpeg','Keyboard'=>'keyboard.jpeg','Headphones'=>'headphone.webp','Pens'=>'pen.webp'];
                                $image=$imageMap[$product->name]??'default.jpg';
                            @endphp
                            <img src="{{ asset('images/'.$image) }}" alt="{{ $product->name }}" class="rounded me-2" style="width: 40px; height: 40px; object-fit: cover;">
                            <span class="text-truncate" style="max-width: 150px;">{{ $product->name }}</span>
                        </div>
                    </td>
                    <td>{{ $product->category }}</td>
                    <td class="text-truncate" style="max-width: 200px;">{{ $product->description }}</td>
                    <td>{{ number_format($product->price,2) }}</td>
                    <td>
                        <span class="badge {{ $product->stock > 10 ? 'bg-success' : ($product->stock > 0 ? 'bg-warning' : 'bg-danger') }}">
                            {{ $product->stock }}
                        </span>
                    </td>
                    <td>₹{{ number_format($product->price * $product->stock,2) }}</td>
                    <td>
                        <div class="d-flex flex-wrap gap-1">
                            <a href="{{ route('invent.product.edit',$product->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('invent.product.delete',$product->id) }}" method="POST" class="d-inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            <a href="{{ route('invent.product.stock',$product->id) }}" class="btn btn-info btn-sm">
                                <i class="bi bi-plus-lg"></i>
                            </a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @elseif(in_array(session('role'), ['admin', 'manager']))
    <div class="card mb-4">
        <div class="card-body text-center">
            <div class="empty-state">
                <i class="bi bi-box-seam"></i>
                <p>No products found</p>
            </div>
        </div>
    </div>
    @endif

    {{-- SUPPLIER'S ORDERS TABLE --}}
    @if(session('role') == 'supplier')
    <div class="table-responsive mb-4">
        <h5 class="section-title">
            <i class="bi bi-list-check"></i> My Assigned Orders
        </h5>
        <table class="table table-bordered table-striped align-middle supplier-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>User</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Order Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($assignedOrders->count() > 0)
                    @foreach($assignedOrders as $order)
                    <tr class="supplier-orders">
                        <td>{{ $order->id }}</td>
                        <td>{{ $order->user->username ?? 'User' }}</td>
                        <td>₹{{ number_format($order->total_amount,2) }}</td>
                        <td>
                            @php
                                $statusBadge = match($order->status) {
                                    'confirmed' => 'warning',
                                    'in process' => 'info',
                                    'delivery' => 'primary',
                                    'completed' => 'success',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $statusBadge }}">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                        <td>
                            @if($order->status == 'confirmed')
                            <form action="{{ route('orders.markInProcess', $order->id) }}" method="POST" class="mb-2">
                                @csrf
                                <button type="submit" class="btn btn-info btn-sm w-100 mark-process-btn">
                                    <i class="bi bi-gear me-1"></i> Start Processing
                                </button>
                            </form>
                            @elseif($order->status == 'in process')
                            <form action="{{ route('orders.mark-sent', $order->id) }}" method="POST" class="mark-sent-form">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm w-100 mark-sent-btn">
                                    <i class="bi bi-truck me-1"></i> Mark as Sent
                                </button>
                            </form>
                            @elseif($order->status == 'delivery')
                                <span class="badge bg-info w-100">
                                    <i class="bi bi-truck me-1"></i>
                                    Out for Delivery
                                </span>
                            @elseif($order->status == 'completed')
                                <span class="badge bg-success w-100">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Delivered
                                </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                @else
                <tr>
                    <td colspan="6" class="text-center">
                        <div class="empty-state">
                            <i class="bi bi-cart-check"></i>
                            <p>No orders assigned to you</p>
                        </div>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endif

    {{-- ORDERS MANAGEMENT TABLE - Only for Admin/Manager --}}
    {{-- ORDERS MANAGEMENT TABLE - Only for Admin/Manager --}}
@if(in_array(session('role'), ['admin', 'manager']))
<div class="table-responsive mb-4">
    <h5 class="section-title">
        <i class="bi bi-cart-x"></i> Orders Management ({{ $unassignedOrders->count() }})
    </h5>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Total</th>
                <th>Status</th>
                <th>Supplier</th>
                <th>Order Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @if($unassignedOrders->count() > 0)
                @foreach($unassignedOrders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->username ?? 'User' }}</td>
                    <td>₹{{ number_format($order->total_amount,2) }}</td>
                    <td>
                        @php
                            $statusBadge = match($order->status) {
                                'pending' => 'secondary',
                                'confirmed' => 'success',
                                'in process' => 'warning',
                                'delivery' => 'primary',
                                'completed' => 'success',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $statusBadge }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>
                        @if($order->supplier)
                            <span class="text-success">
                                <i class="bi bi-check-circle me-1"></i>
                                {{ $order->supplier->name }}
                            </span>
                        @else
                            <span class="text-muted">Not assigned</span>
                        @endif
                    </td>
                    <td>{{ $order->created_at->format('M d, Y H:i') }}</td>
                    <td>
                        @if(!$order->supplier_id && in_array($order->status, ['confirmed', 'pending']))
                        <form action="{{ route('order.assign.supplier', $order->id) }}" method="POST" class="mb-2 assign-form">
                            @csrf
                            <select name="supplier_id" required class="form-select form-select-sm mb-1">
                                <option value="">--Select Supplier--</option>
                                @foreach($suppliers->where('status','active') as $supplier)
                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary btn-sm w-100 assign-btn">
                                <i class="bi bi-check-lg me-1"></i> Assign Supplier
                            </button>
                        </form>
                        @else
                            <div class="d-flex flex-column gap-1">
                                @if($order->status == 'in process')
                                    <form action="{{ route('orders.mark-sent', $order->id) }}" method="POST" class="mark-sent-form">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm w-100 mark-sent-btn">
                                            <i class="bi bi-truck me-1"></i> Mark as Sent
                                        </button>
                                    </form>
                                    <small class="text-muted text-center">Order is being processed</small>
                                @elseif($order->status == 'delivery')
                                    <span class="badge bg-info w-100">
                                        <i class="bi bi-truck me-1"></i>
                                        Out for Delivery
                                    </span>
                                    <small class="text-muted text-center">Waiting for customer confirmation</small>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success w-100">
                                        <i class="bi bi-check-circle me-1"></i>
                                        Delivered Successfully
                                    </span>
                                    <small class="text-muted text-center">
                                        Completed on {{ $order->updated_at->format('M d, Y') }}
                                    </small>
                                @else
                                    <span class="badge bg-secondary w-100">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                    @if($order->status == 'pending')
                                        <small class="text-muted text-center">Waiting for payment</small>
                                    @endif
                                @endif
                            </div>
                        @endif
                    </td>
                </tr>
                @endforeach
            @else
            <tr>
                <td colspan="7" class="text-center">
                    <div class="empty-state">
                        <i class="bi bi-cart-check"></i>
                        <p>No orders to manage</p>
                    </div>
                </td>
            </tr>
            @endif
        </tbody>
    </table>
</div>
@endif

    {{-- SUPPLIERS TABLE - Only for Admin/Manager --}}
    @if(in_array(session('role'), ['admin', 'manager']))
    <div class="table-responsive mb-4">
        <h5 class="section-title">
            <i class="bi bi-truck"></i> Suppliers
        </h5>
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @if($suppliers->count() > 0)
                    @foreach($suppliers as $index => $supplier)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->email ?? 'N/A' }}</td>
                        <td>{{ $supplier->register->phone ?? 'N/A' }}</td>
                        <td>
                            @if($supplier->status === 'active')
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                @else
                <tr>
                    <td colspan="6" class="text-center">
                        <div class="empty-state">
                            <i class="bi bi-truck"></i>
                            <p>No suppliers found.</p>
                        </div>
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>
    @endif
</div>

<!-- Admin Action Animation -->
<div class="admin-animation" id="adminAnimation">
    <div class="admin-animation-content">
        <div class="spinner @if(session('role') == 'supplier') supplier-spinner @endif"></div>
        <h3 id="adminAnimationTitle" class="mb-3">Processing...</h3>
        <p id="adminAnimationMessage" class="text-muted">Please wait while we process your request</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        @if(session('role')=='manager')
            const userBtn = document.getElementById('managerUserView');
            const adminBtn = document.getElementById('managerAdminView');
            if(userBtn && adminBtn){
                userBtn.addEventListener('click', ()=>{
                    window.location.href = "{{ route('user.dashboard', ['userId' => Auth::id()]) }}";
                });
                adminBtn.addEventListener('click', ()=>{
                    alert('You are already in Admin View');
                });
            }
        @endif

        // Assign supplier form animation
        const assignForms = document.querySelectorAll('.assign-form');
        assignForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const btn = this.querySelector('.assign-btn');
                const originalText = btn.innerHTML;
                
                // Show animation
                showAdminAnimation('Assigning Supplier', 'Assigning supplier to order...');
                
                // Disable button and show loading
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Assigning...';
                
                // Submit form after animation
                setTimeout(() => {
                    form.submit();
                }, 2000);
            });
        });

        // Mark as sent form animation
        const markSentForms = document.querySelectorAll('.mark-sent-form');
        markSentForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const btn = this.querySelector('.mark-sent-btn');
                const originalText = btn.innerHTML;
                
                // Show animation
                showAdminAnimation('Marking as Sent', 'Updating order status to delivery...');
                
                // Disable button and show loading
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Updating...';
                
                // Submit form after animation
                setTimeout(() => {
                    form.submit();
                }, 2000);
            });
        });

        // Mark as in process form animation (for suppliers)
        const markProcessForms = document.querySelectorAll('.mark-process-btn');
        markProcessForms.forEach(btn => {
            btn.addEventListener('click', function(e) {
                const form = this.closest('form');
                if (form) {
                    e.preventDefault();
                    
                    const originalText = this.innerHTML;
                    
                    // Show animation
                    showAdminAnimation('Starting Processing', 'Marking order as in process...');
                    
                    // Disable button and show loading
                    this.disabled = true;
                    this.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Processing...';
                    
                    // Submit form after animation
                    setTimeout(() => {
                        form.submit();
                    }, 2000);
                }
            });
        });

        function showAdminAnimation(title, message) {
            const animation = document.getElementById('adminAnimation');
            const titleElement = document.getElementById('adminAnimationTitle');
            const messageElement = document.getElementById('adminAnimationMessage');
            
            titleElement.textContent = title;
            messageElement.textContent = message;
            animation.style.display = 'flex';
            
            // Hide animation after 2 seconds (form will submit before this)
            setTimeout(() => {
                animation.style.display = 'none';
            }, 2000);
        }

        // Add loading state to page when navigating
        document.addEventListener('click', function(e) {
            if (e.target.matches('a') && e.target.href && !e.target.matches('.dropdown-item')) {
                document.body.classList.add('loading');
            }
        });

        // Improved dropdown behavior for mobile
        if (window.innerWidth < 768) {
            document.querySelectorAll('.dropdown-toggle').forEach(toggle => {
                toggle.addEventListener('click', function(e) {
                    const dropdown = this.closest('.dropdown');
                    const isOpen = dropdown.classList.contains('show');
                    
                    // Close all other dropdowns
                    document.querySelectorAll('.dropdown').forEach(d => {
                        if (d !== dropdown) {
                            d.classList.remove('show');
                        }
                    });
                    
                    // Toggle current dropdown
                    if (!isOpen) {
                        dropdown.classList.add('show');
                    }
                });
            });
            
            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!e.target.closest('.dropdown')) {
                    document.querySelectorAll('.dropdown').forEach(d => {
                        d.classList.remove('show');
                    });
                }
            });
        }
    });
</script>
</body>
</html>