<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Dashboard - {{ $user->username }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
            --success-gradient: linear-gradient(135deg, #20c997, #198754);
            --warning-gradient: linear-gradient(135deg, #ffc107, #fd7e14);
        }
        
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e6e9f0 100%);
            min-height: 100vh;
            margin: 0;
        }
        
        .navbar {
            background: var(--primary-gradient);
            box-shadow: 0 5px 20px rgba(0,0,0,0.25);
        }
        
        .user-welcome {
            background: var(--success-gradient);
            color: white;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .card {
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            border: none;
        }
        
        .product-card {
            transition: transform 0.3s;
        }
        
        .product-card:hover {
            transform: translateY(-5px);
        }
        
        #movableCart {
            position: fixed;
            top: 80px;
            right: 20px;
            z-index: 1100;
            cursor: move;
            border-radius: 50px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);
            transition: 0.2s;
        }
        
        #movableCart a {
            display: flex;
            align-items: center;
            background: var(--primary-gradient);
            color: #fff;
            font-weight: bold;
            padding: 0.75rem 1.5rem;
            border-radius: 50px;
            text-decoration: none;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        #movableCart a:hover {
            transform: scale(1.08);
            box-shadow: 0 12px 28px rgba(0,0,0,0.4);
        }

        .order-status-badge {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }

        .tracking-timeline {
            position: relative;
            padding-left: 30px;
        }

        .tracking-timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .tracking-step {
            position: relative;
            margin-bottom: 20px;
        }

        .tracking-step::before {
            content: '';
            position: absolute;
            left: -23px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #6c757d;
            border: 2px solid #fff;
        }

        .tracking-step.active::before {
            background: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
        }

        .tracking-step.completed::before {
            background: #198754;
        }

        .stats-card {
            transition: transform 0.3s ease;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        /* Confirm Order Animation Styles */
        .confirm-animation {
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

        .animation-content {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        .checkmark {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: block;
            stroke-width: 2;
            stroke: #4bb71b;
            stroke-miterlimit: 10;
            margin: 0 auto 2rem;
            box-shadow: inset 0px 0px 0px #4bb71b;
            animation: fill .4s ease-in-out .4s forwards, scale .3s ease-in-out .9s both;
        }

        .checkmark__circle {
            stroke-dasharray: 166;
            stroke-dashoffset: 166;
            stroke-width: 2;
            stroke-miterlimit: 10;
            stroke: #4bb71b;
            fill: none;
            animation: stroke 0.6s cubic-bezier(0.65, 0, 0.45, 1) forwards;
        }

        .checkmark__check {
            transform-origin: 50% 50%;
            stroke-dasharray: 48;
            stroke-dashoffset: 48;
            animation: stroke 0.3s cubic-bezier(0.65, 0, 0.45, 1) 0.8s forwards;
        }

        @keyframes stroke {
            100% {
                stroke-dashoffset: 0;
            }
        }

        @keyframes scale {
            0%, 100% {
                transform: none;
            }
            50% {
                transform: scale3d(1.1, 1.1, 1);
            }
        }

        @keyframes fill {
            100% {
                box-shadow: inset 0px 0px 0px 30px #4bb71b;
            }
        }

        .progress-container {
            margin-top: 2rem;
            display: none;
        }

        .progress-custom {
            height: 30px;
            border-radius: 15px;
            background: #f1f3f4;
            overflow: hidden;
            box-shadow: inset 0 2px 5px rgba(0,0,0,0.1);
        }

        .progress-bar-custom {
            background: var(--success-gradient);
            transition: width 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark">
    <div class="container">
        <span class="navbar-brand mb-0 h1">
            <i class="bi bi-person-circle me-2"></i>Welcome, {{ $user->username }}
        </span>
        <div class="d-flex align-items-center">
            <span class="text-white me-3">User ID: {{ $user->id }}</span>
            <a href="{{ route('invent.about') }}" class="text-white me-3">
                <i class="bi bi-info-circle me-1"></i> About
            </a>
            <a href="{{ route('invent.contact') }}" class="text-white me-3">
                <i class="bi bi-envelope me-1"></i> Contact
            </a>
            <form action="{{ route('invent.logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Logout
                </button>
            </form>
        </div>
    </div>
</nav>

<div class="container mt-4">
    <!-- Movable Cart -->
    @if(isset($cartCount) && $cartCount > 0)
    <div id="movableCart">
        <a href="{{ route('cart.show') }}" class="text-decoration-none">
            <i class="bi bi-cart3 me-2"></i> Cart
            <span class="badge rounded-pill bg-danger ms-1">{{ $cartCount }}</span>
        </a>
    </div>
    @endif

    <!-- Success Messages -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>
        @if(is_array(session('success')))
            {{ session('success')['message'] ?? session('success') }}
        @else
            {{ session('success') }}
        @endif
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Welcome Section -->
    <div class="user-welcome">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3><i class="bi bi-person-badge me-2"></i>Personal Dashboard</h3>
                <p class="mb-0">Welcome to your personal shopping dashboard, {{ $user->username }}!</p>
            </div>
            <div class="col-md-6 text-end">
                <div class="d-flex gap-2 justify-content-end">
                    <button class="btn btn-light" data-bs-toggle="modal" data-bs-target="#orderHistoryModal">
                        <i class="bi bi-clock-history me-1"></i> Order History
                    </button>
                    <button class="btn btn-warning" data-bs-toggle="modal" data-bs-target="#trackOrdersModal">
                        <i class="bi bi-truck me-1"></i> Track Orders
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-white bg-primary stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $userOrders->where('status', 'confirmed')->count() }}</h4>
                            <p class="mb-0">Confirmed</p>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-secondary stats-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ $userOrders->count() }}</h4>
                            <p class="mb-0">Total Orders</p>
                        </div>
                        <i class="bi bi-cart-check fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search Bar -->
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <h4 class="mb-0"><i class="bi bi-grid-3x3-gap me-2"></i> Products</h4>
                <form action="{{ route('user.dashboard', ['userId' => $user->id]) }}" method="GET" class="d-flex" style="max-width: 400px;">
                    <input type="text" name="search" class="form-control me-2" placeholder="Search products..." value="{{ $search ?? '' }}">
                    <button class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Search
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Products Grid -->
    @if(isset($products) && $products->count() > 0)
    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach($products as $product)
            @php
                $imageMap = [
                    'Laptop' => 'laptop.jpeg',
                    'Mobile' => 'iphone.webp', 
                    'Mouse' => 'mouse.jpeg',
                    'Keyboard' => 'keyboard.jpeg',
                    'Headphones' => 'headphone.webp',
                    'Pens' => 'pen.webp'
                ];
                $image = $imageMap[$product->name] ?? 'default.jpg';
            @endphp
            <div class="col">
                <div class="card product-card h-100">
                    <img src="{{ asset('images/'.$image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $product->name }}</h5>
                        <p class="card-text text-muted">{{ $product->category }}</p>
                        <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                        <p class="fw-bold text-primary">₹{{ number_format($product->price, 2) }}</p>
                        <p class="card-text">
                            <small class="text-{{ $product->stock > 10 ? 'success' : ($product->stock > 0 ? 'warning' : 'danger') }}">
                                Stock: {{ $product->stock }}
                            </small>
                        </p>
                        
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mb-2">
                            @csrf
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="bi bi-plus-slash-minus"></i></span>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-cart-plus me-1"></i> Add to Cart
                            </button>
                        </form>
                        
                        <form action="{{ route('product.order', $product->id) }}" method="POST" class="direct-order-form">
                            @csrf
                            <div class="input-group mb-2">
                                <span class="input-group-text"><i class="bi bi-plus-slash-minus"></i></span>
                                <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock }}" class="form-control">
                            </div>
                            <button type="submit" class="btn btn-primary w-100 direct-order-btn">
                                <i class="bi bi-lightning me-1"></i> Order Now
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @else
        <div class="text-center py-5">
            <i class="bi bi-search" style="font-size: 4rem; opacity: 0.3;"></i>
            <h4 class="mt-3 text-muted">No products found</h4>
            <p class="text-muted">Try adjusting your search criteria</p>
        </div>
    @endif
</div>

<!-- Confirm Order Animation -->
<div class="confirm-animation" id="confirmAnimation">
    <div class="animation-content">
        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none"/>
            <path class="checkmark__check" fill="none" d="M14.1 27.2l7.1 7.2 16.7-16.8"/>
        </svg>
        <h3 class="text-success mb-3">Order Confirmed!</h3>
        <p class="text-muted">Your order has been successfully placed and is being processed.</p>
        <div class="progress-container mt-4" id="progressContainer">
            <div class="progress-custom">
                <div class="progress-bar-custom" id="progressBar">Redirecting...</div>
            </div>
        </div>
    </div>
</div>

<!-- Order History Modal -->
<div class="modal fade" id="orderHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-clock-history me-2"></i>My Order History
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @if($userOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($userOrders as $order)
                                    <tr>
                                        <td><strong>#{{ $order->id }}</strong></td>
                                        <td>₹{{ number_format($order->total_amount, 2) }}</td>
                                        <td>
                                            @php
                                                $statusColor = match($order->status) {
                                                    'confirmed' => 'success',
                                                    'in process' => 'warning',
                                                    'delivery' => 'primary',
                                                    'completed' => 'success',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }} order-status-badge">
                                                {{ ucfirst($order->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $order->created_at->format('M d, Y') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-cart-x" style="font-size: 3rem; opacity: 0.3;"></i>
                        <p class="mt-3 text-muted">No orders found</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Delivery Address Modal -->
<div class="modal fade" id="deliveryAddressModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">
                    <i class="bi bi-truck me-2"></i>Delivery Address
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="deliveryAddressForm" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" id="modal_product_id">
                    <input type="hidden" name="quantity" id="modal_quantity">
                    
                    <div class="mb-3">
                        <label for="delivery_address" class="form-label">Delivery Address *</label>
                        <textarea class="form-control" id="delivery_address" name="delivery_address" rows="4" 
                                  placeholder="Enter your complete delivery address" required>{{ $user->address }}</textarea>
                        <div class="form-text">We'll deliver your order to this address</div>
                    </div>
                    
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="save_address" name="save_address">
                        <label class="form-check-label" for="save_address">
                            Save this as my default delivery address
                        </label>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i> Confirm Order
                        </button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Track Orders Modal -->
<div class="modal fade" id="trackOrdersModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title">
                    <i class="bi bi-truck me-2"></i>Track My Orders
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                @php
                    // Get user's orders for tracking
                    $trackingOrders = \App\Models\Order::where('register_id', $user->id)
                        ->with(['supplier', 'orderItems.product'])
                        ->latest()
                        ->get();
                @endphp

                @if($trackingOrders->count() > 0)
                    <div class="row">
                        @foreach($trackingOrders as $order)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                        <h6 class="mb-0">Order #{{ $order->id }}</h6>
                                        <div>
                                            <span class="badge bg-primary">₹{{ number_format($order->total_amount, 2) }}</span>
                                            @if($order->status == 'completed')
                                                <span class="badge bg-success">Delivered</span>
                                            @endif
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <!-- Supplier Info -->
                                        @if($order->supplier)
                                            <div class="mb-3 p-3 bg-light rounded">
                                                <h6 class="mb-2">
                                                    <i class="bi bi-truck me-2"></i>Assigned Supplier
                                                </h6>
                                                <p class="mb-1"><strong>{{ $order->supplier->name }}</strong></p>
                                                @if($order->supplier->email)
                                                    <p class="mb-1 small"><i class="bi bi-envelope me-1"></i>{{ $order->supplier->email }}</p>
                                                @endif
                                                @if($order->supplier->phone)
                                                    <p class="mb-0 small"><i class="bi bi-phone me-1"></i>{{ $order->supplier->phone }}</p>
                                                @endif
                                            </div>
                                        @endif

                                        <!-- Tracking Timeline -->
                                        <div class="tracking-timeline">
                                            @php
                                                $steps = [
                                                    'confirmed' => [
                                                        'icon' => 'bi-check-circle', 
                                                        'title' => 'Order Confirmed', 
                                                        'description' => 'Your order has been confirmed'
                                                    ],
                                                    'in process' => [
                                                        'icon' => 'bi-gear', 
                                                        'title' => 'In Progress', 
                                                        'description' => 'Supplier is processing your order'
                                                    ],
                                                    'delivery' => [
                                                        'icon' => 'bi-truck', 
                                                        'title' => 'Out for Delivery', 
                                                        'description' => 'Order is out for delivery'
                                                    ],
                                                    'completed' => [
                                                        'icon' => 'bi-house-check', 
                                                        'title' => 'Delivered', 
                                                        'description' => 'Order delivered successfully'
                                                    ]
                                                ];
                                                
                                                $currentStep = array_search($order->status, array_keys($steps));
                                                if ($currentStep === false) {
                                                    $currentStep = -1;
                                                }
                                            @endphp

                                            @foreach($steps as $stepKey => $step)
                                                @php
                                                    $stepIndex = array_search($stepKey, array_keys($steps));
                                                    $isCompleted = $stepIndex < $currentStep;
                                                    $isActive = $stepIndex == $currentStep;
                                                @endphp
                                                <div class="tracking-step 
                                                    @if($isCompleted) completed 
                                                    @elseif($isActive) active 
                                                    @endif">
                                                    <div class="d-flex align-items-start">
                                                        <div class="me-3">
                                                            <i class="bi {{ $step['icon'] }} 
                                                                @if($isCompleted) text-success 
                                                                @elseif($isActive) text-primary 
                                                                @else text-muted @endif">
                                                            </i>
                                                        </div>
                                                        <div class="flex-grow-1">
                                                            <h6 class="mb-1 
                                                                @if($stepIndex <= $currentStep) text-dark 
                                                                @else text-muted @endif">
                                                                {{ $step['title'] }}
                                                            </h6>
                                                            <p class="mb-0 small text-muted">{{ $step['description'] }}</p>
                                                            @if($isActive)
                                                                <small class="text-primary">
                                                                    <i class="bi bi-clock me-1"></i>
                                                                    Current Status
                                                                </small>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>

                                        <!-- Order Details -->
                                        <div class="mt-3 p-3 bg-light rounded">
                                            <h6 class="mb-2"><i class="bi bi-info-circle me-2"></i>Order Details</h6>
                                            <div class="row small">
                                                <div class="col-6">
                                                    <strong>Order Date:</strong><br>
                                                    {{ $order->created_at->format('M d, Y h:i A') }}
                                                </div>
                                                <div class="col-6">
                                                    <strong>Last Updated:</strong><br>
                                                    {{ $order->updated_at->format('M d, Y h:i A') }}
                                                </div>
                                            </div>
                                            @if($order->orderItems->count() > 0)
                                                <div class="mt-2">
                                                    <strong>Items:</strong>
                                                    <ul class="mb-0">
                                                        @foreach($order->orderItems as $item)
                                                            <li>{{ $item->product->name ?? 'Product' }} x {{ $item->quantity }}</li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="bi bi-truck" style="font-size: 4rem; opacity: 0.3;"></i>
                        <h4 class="mt-3 text-muted">No Orders Found</h4>
                        <p class="text-muted">You haven't placed any orders yet</p>
                        <a href="{{ route('user.dashboard', ['userId' => $user->id]) }}" class="btn btn-primary">
                            <i class="bi bi-cart me-1"></i> Start Shopping
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Make cart movable
    document.addEventListener('DOMContentLoaded', function() {
        const cart = document.getElementById('movableCart');
        if (cart) {
            let isDragging = false;
            let currentX, currentY, initialX, initialY, xOffset = 0, yOffset = 0;

            cart.addEventListener("mousedown", dragStart);
            cart.addEventListener("mouseup", dragEnd);
            cart.addEventListener("mousemove", drag);

            function dragStart(e) {
                initialX = e.clientX - xOffset;
                initialY = e.clientY - yOffset;
                if (e.target === cart || e.target.closest('a')) {
                    isDragging = true;
                }
            }

            function dragEnd() {
                initialX = currentX;
                initialY = currentY;
                isDragging = false;
            }

            function drag(e) {
                if (isDragging) {
                    e.preventDefault();
                    currentX = e.clientX - initialX;
                    currentY = e.clientY - initialY;
                    xOffset = currentX;
                    yOffset = currentY;
                    setTranslate(currentX, currentY, cart);
                }
            }

            function setTranslate(xPos, yPos, el) {
                el.style.transform = "translate3d(" + xPos + "px, " + yPos + "px, 0)";
            }
        }

        // Handle Order Now button click - show delivery address modal
        const directOrderForms = document.querySelectorAll('.direct-order-form');
        directOrderForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const productId = this.closest('.card').querySelector('form').action.split('/').pop();
                const quantity = this.querySelector('input[name="quantity"]').value;
                
                // Set values in modal form
                document.getElementById('modal_product_id').value = productId;
                document.getElementById('modal_quantity').value = quantity;
                document.getElementById('deliveryAddressForm').action = this.action;
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('deliveryAddressModal'));
                modal.show();
            });
        });

        // Handle modal form submission
        document.getElementById('deliveryAddressForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const form = this;
            const modal = bootstrap.Modal.getInstance(document.getElementById('deliveryAddressModal'));
            const btn = form.querySelector('button[type="submit"]');
            const originalText = btn.innerHTML;
            
            // Show loading state
            btn.disabled = true;
            btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Placing Order...';
            
            // Show animation
            showOrderAnimation();
            
            // Submit form after animation
            setTimeout(() => {
                form.submit();
            }, 2000);
        });

        // Delivery confirmation animation
        const deliveryForms = document.querySelectorAll('.delivery-form');
        deliveryForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const btn = this.querySelector('.delivery-btn');
                const originalText = btn.innerHTML;
                
                // Show animation
                showDeliveryAnimation();
                
                // Disable button and show loading
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Confirming...';
                
                // Submit form after animation
                setTimeout(() => {
                    form.submit();
                }, 3000);
            });
        });

        function showOrderAnimation() {
            const animation = document.getElementById('confirmAnimation');
            const progressBar = document.getElementById('progressBar');
            const progressContainer = document.getElementById('progressContainer');
            
            animation.style.display = 'flex';
            progressContainer.style.display = 'block';
            progressBar.style.width = '0%';
            progressBar.textContent = 'Processing your order...';
            
            // Animate progress bar
            let width = 0;
            const interval = setInterval(() => {
                if (width >= 100) {
                    clearInterval(interval);
                    progressBar.textContent = 'Order Confirmed! Redirecting...';
                } else {
                    width += 2;
                    progressBar.style.width = width + '%';
                    
                    if (width < 30) {
                        progressBar.textContent = `Processing ${width}%`;
                    } else if (width < 60) {
                        progressBar.textContent = `Confirming ${width}%`;
                    } else if (width < 90) {
                        progressBar.textContent = `Finalizing ${width}%`;
                    }
                }
            }, 50);
        }

        function showDeliveryAnimation() {
            const animation = document.getElementById('confirmAnimation');
            const progressBar = document.getElementById('progressBar');
            const progressContainer = document.getElementById('progressContainer');
            
            // Update text for delivery confirmation
            animation.querySelector('h3').textContent = 'Delivery Confirmed!';
            animation.querySelector('p').textContent = 'Thank you for confirming your order receipt.';
            
            animation.style.display = 'flex';
            progressContainer.style.display = 'block';
            progressBar.style.width = '0%';
            progressBar.textContent = 'Confirming delivery...';
            
            // Animate progress bar
            let width = 0;
            const interval = setInterval(() => {
                if (width >= 100) {
                    clearInterval(interval);
                    progressBar.textContent = 'Delivery Confirmed! Updating...';
                } else {
                    width += 2;
                    progressBar.style.width = width + '%';
                    
                    if (width < 40) {
                        progressBar.textContent = `Confirming ${width}%`;
                    } else if (width < 80) {
                        progressBar.textContent = `Updating status ${width}%`;
                    }
                }
            }, 50);
        }
    });

    // Auto-refresh tracking every 30 seconds when modal is open
    setInterval(() => {
        const trackModal = document.getElementById('trackOrdersModal');
        if (trackModal && trackModal.classList.contains('show')) {
            location.reload();
        }
    }, 30000);
</script>
</body>
</html>