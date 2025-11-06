<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Shopping Cart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ===== CSS Variables ===== */
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
            --secondary-gradient: linear-gradient(135deg, #ff7e5f, #feb47b);
            --success-gradient: linear-gradient(135deg, #20c997, #198754);
            --warning-gradient: linear-gradient(135deg, #ffc107, #fd7e14);
            --card-shadow: 0 15px 40px rgba(0,0,0,0.1);
            --hover-shadow: 0 20px 50px rgba(0,0,0,0.15);
        }

        /* ===== Base Styles ===== */
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            position: relative;
        }

        /* ===== Draggable Cart Container ===== */
        #cartContainer {
            max-width: 950px;
            position: absolute;
            top: 50px;
            left: 50px;
            cursor: move;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .cart-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .cart-card:hover {
            box-shadow: var(--hover-shadow);
        }

        /* ===== Cart Header ===== */
        .cart-header {
            text-align: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #f1f3f4;
        }

        .cart-title {
            font-size: 2.2rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .cart-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
        }

        /* ===== Table Styles ===== */
        .table-custom {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }

        .table-custom thead {
            background: var(--primary-gradient);
            color: white;
        }

        .table-custom th {
            border: none;
            padding: 1.25rem 1rem;
            font-weight: 600;
            font-size: 1rem;
        }

        .table-custom td {
            border: none;
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f3f4;
            transition: all 0.3s ease;
        }

        .table-custom tbody tr {
            transition: all 0.3s ease;
        }

        .table-custom tbody tr:hover {
            background: rgba(13, 110, 253, 0.05);
            transform: translateX(5px);
        }

        .table-custom tbody tr:hover td {
            background: transparent;
        }

        .product-name {
            font-weight: 600;
            color: #2d3748;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .quantity-badge {
            background: var(--primary-gradient);
            color: white;
            border-radius: 20px;
            padding: 0.5rem 1rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .price-amount {
            font-weight: 600;
            color: #2d3748;
        }

        /* ===== Action Buttons ===== */
        .btn-remove {
            background: linear-gradient(135deg, #dc3545, #e83e8c);
            color: white;
            border: none;
            border-radius: 8px;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
            font-weight: 500;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-remove:hover {
            background: linear-gradient(135deg, #c82333, #dc3545);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.3);
            color: white;
        }

        .btn-confirm {
            background: var(--success-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 1rem 2.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 8px 20px rgba(32, 201, 151, 0.3);
            margin: 0 auto;
        }

        .btn-confirm:hover {
            background: linear-gradient(135deg, #198754, #20c997);
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(32, 201, 151, 0.4);
            color: white;
        }

        /* ===== Empty Cart State ===== */
        .empty-cart {
            text-align: center;
            padding: 3rem 2rem;
            color: #6c757d;
        }

        .empty-cart-icon {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1.5rem;
        }

        .empty-cart-text {
            font-size: 1.2rem;
            margin-bottom: 2rem;
        }

        /* ===== Grand Total Section ===== */
        .grand-total {
            background: var(--primary-gradient);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .total-label {
            font-size: 1.1rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            opacity: 0.9;
        }

        .total-amount {
            font-size: 2rem;
            font-weight: 700;
            margin: 0;
        }

        /* ===== Back Button ===== */
        .back-button {
            background: white;
            color: #0d6efd;
            border: 2px solid #0d6efd;
            border-radius: 50px;
            padding: 12px 35px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.2);
            margin-top: 2rem;
        }

        .back-button:hover {
            background: #0d6efd;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.3);
        }

        /* ===== Animations ===== */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .cart-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 768px) {
            #cartContainer {
                position: relative;
                top: auto;
                left: auto;
                margin: 0 auto;
            }
            
            .cart-card {
                padding: 2rem 1.5rem;
            }
            
            .cart-title {
                font-size: 1.8rem;
            }
            
            .table-custom {
                font-size: 0.9rem;
            }
            
            .table-custom th,
            .table-custom td {
                padding: 1rem 0.75rem;
            }
        }

        @media (max-width: 576px) {
            body {
                padding: 10px;
            }
            
            .cart-card {
                padding: 1.5rem;
            }
            
            .cart-title {
                font-size: 1.5rem;
            }
            
            .btn-confirm, .back-button {
                width: 100%;
                justify-content: center;
            }
            
            .table-responsive {
                font-size: 0.8rem;
            }
        }

        /* ===== Drag State Styles ===== */
        .dragging {
            cursor: grabbing !important;
            box-shadow: 0 25px 60px rgba(0,0,0,0.25) !important;
            transform: scale(1.02) !important;
        }
    </style>
</head>
<body>

<div id="cartContainer">
    <div class="cart-card">
        <!-- Cart Header -->
        <div class="cart-header">
            <h1 class="cart-title">
                <i class="bi bi-cart3"></i> Your Shopping Cart
            </h1>
            <p class="cart-subtitle">Review your items and proceed to checkout</p>
        </div>

        @if(session('cart') && count(session('cart')) > 0)
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th>Total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach(session('cart') as $id => $item)
                            @php 
                                $total = $item['price'] * $item['quantity']; 
                                $grandTotal += $total; 
                            @endphp
                            <tr>
                                <td>
                                    <div class="product-name">
                                        <i class="bi bi-box text-primary"></i>
                                        {{ $item['name'] }}
                                    </div>
                                </td>
                                <td class="price-amount">₹{{ number_format($item['price'], 2) }}</td>
                                <td>
                                    <span class="quantity-badge">{{ $item['quantity'] }}</span>
                                </td>
                                <td class="price-amount">₹{{ number_format($total, 2) }}</td>
                                <td>
                                    <a href="{{ route('cart.remove', $id) }}" class="btn-remove">
                                        <i class="bi bi-trash"></i> Remove
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Grand Total -->
            <div class="grand-total">
                <div class="total-label">Total Amount</div>
                <div class="total-amount">₹{{ number_format($grandTotal, 2) }}</div>
            </div>

            <!-- Confirm Order Form -->
            <form action="{{ route('cart.confirm') }}" method="POST">
                @csrf
                <div class="text-center">
                    <button type="submit" class="btn-confirm">
                        <i class="bi bi-check-circle"></i> Confirm Order
                    </button>
                </div>
            </form>
        @else
            <!-- Empty Cart State -->
            <div class="empty-cart">
                <div class="empty-cart-icon">
                    <i class="bi bi-cart-x"></i>
                </div>
                <h4 class="empty-cart-text">Your cart is empty</h4>
                <p class="text-muted">Add some products to get started!</p>
            </div>
        @endif

        <!-- Back Button -->
        <div class="text-center">
            <a href="{{ route('invent.dashboard') }}" class="back-button">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Enhanced Draggable JS -->
<script>
    const cart = document.getElementById("cartContainer");
    const cartCard = document.querySelector(".cart-card");
    let isDragging = false;
    let offsetX, offsetY;

    cart.addEventListener("mousedown", (e) => {
        if (e.target.closest('a') || e.target.closest('button')) {
            return; // Don't drag if clicking on buttons or links
        }
        
        isDragging = true;
        offsetX = e.clientX - cart.offsetLeft;
        offsetY = e.clientY - cart.offsetTop;
        cartCard.classList.add('dragging');
        e.preventDefault();
    });

    document.addEventListener("mousemove", (e) => {
        if (isDragging) {
            const newX = e.clientX - offsetX;
            const newY = e.clientY - offsetY;
            
            // Keep cart within viewport bounds
            const maxX = window.innerWidth - cart.offsetWidth;
            const maxY = window.innerHeight - cart.offsetHeight;
            
            cart.style.left = Math.max(0, Math.min(newX, maxX)) + "px";
            cart.style.top = Math.max(0, Math.min(newY, maxY)) + "px";
        }
    });

    document.addEventListener("mouseup", () => {
        if (isDragging) {
            isDragging = false;
            cartCard.classList.remove('dragging');
        }
    });

    // Touch support for mobile devices
    cart.addEventListener("touchstart", (e) => {
        if (e.target.closest('a') || e.target.closest('button')) {
            return;
        }
        
        isDragging = true;
        const touch = e.touches[0];
        offsetX = touch.clientX - cart.offsetLeft;
        offsetY = touch.clientY - cart.offsetTop;
        cartCard.classList.add('dragging');
        e.preventDefault();
    });

    document.addEventListener("touchmove", (e) => {
        if (isDragging) {
            const touch = e.touches[0];
            const newX = touch.clientX - offsetX;
            const newY = touch.clientY - offsetY;
            
            const maxX = window.innerWidth - cart.offsetWidth;
            const maxY = window.innerHeight - cart.offsetHeight;
            
            cart.style.left = Math.max(0, Math.min(newX, maxX)) + "px";
            cart.style.top = Math.max(0, Math.min(newY, maxY)) + "px";
            e.preventDefault();
        }
    });

    document.addEventListener("touchend", () => {
        if (isDragging) {
            isDragging = false;
            cartCard.classList.remove('dragging');
        }
    });
</script>

</body>
</html>