<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Order - Inventory Management</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    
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
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            min-height: 100vh;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
        }

        /* ===== Header Section ===== */
        .order-header {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            margin-bottom: 2rem;
            border-left: 6px solid #0d6efd;
        }

        .order-title {
            font-size: 2.2rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 0.5rem;
        }

        .order-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
        }

        /* ===== Order Info Cards ===== */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: var(--card-shadow);
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--hover-shadow);
        }

        .info-card:nth-child(2) {
            border-left-color: #20c997;
        }

        .info-card:nth-child(3) {
            border-left-color: #ffc107;
        }

        .info-card:nth-child(4) {
            border-left-color: #6f42c1;
        }

        .info-label {
            font-size: 0.9rem;
            color: #6c757d;
            font-weight: 500;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .info-value {
            font-size: 1.1rem;
            font-weight: 600;
            color: #2d3748;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .status-confirmed {
            background: rgba(32, 201, 151, 0.1);
            color: #198754;
            border: 1px solid rgba(32, 201, 151, 0.3);
        }

        .status-in-process {
            background: rgba(255, 193, 7, 0.1);
            color: #fd7e14;
            border: 1px solid rgba(255, 193, 7, 0.3);
        }

        .status-delivery {
            background: rgba(13, 110, 253, 0.1);
            color: #0d6efd;
            border: 1px solid rgba(13, 110, 253, 0.3);
        }

        .status-completed {
            background: rgba(111, 66, 193, 0.1);
            color: #6f42c1;
            border: 1px solid rgba(111, 66, 193, 0.3);
        }

        /* ===== Products Table ===== */
        .products-section {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            margin-bottom: 2rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .table-custom {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        }

        .table-custom thead {
            background: var(--primary-gradient);
            color: white;
        }

        .table-custom th {
            border: none;
            padding: 1.25rem 1rem;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .table-custom td {
            border: none;
            padding: 1.25rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f3f4;
        }

        .table-custom tbody tr {
            transition: all 0.3s ease;
        }

        .table-custom tbody tr:hover {
            background: rgba(13, 110, 253, 0.05);
            transform: translateX(5px);
        }

        .table-custom tfoot {
            background: #f8f9fa;
            font-weight: 600;
        }

        .table-custom tfoot th {
            background: #f8f9fa;
            color: #2d3748;
        }

        /* ===== Order Actions Section ===== */
        .actions-section {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            margin-bottom: 2rem;
            text-align: center;
        }

        .btn-confirm {
            background: var(--success-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px 35px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 8px 20px rgba(32, 201, 151, 0.3);
        }

        .btn-confirm:hover {
            background: linear-gradient(135deg, #198754, #20c997);
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(32, 201, 151, 0.4);
            color: white;
        }

        .btn-confirm:disabled {
            background: #6c757d;
            transform: none;
            box-shadow: none;
        }

        .order-completed {
            background: rgba(25, 135, 84, 0.1);
            border: 1px solid rgba(25, 135, 84, 0.2);
            border-radius: 15px;
            padding: 2rem;
            color: #198754;
            font-size: 1.1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        /* ===== Progress Bar ===== */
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
        }

        .back-button:hover {
            background: #0d6efd;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.3);
        }

        /* ===== Tracking Timeline ===== */
        .tracking-timeline {
            background: white;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 2.5rem;
            margin-bottom: 2rem;
        }

        .timeline {
            position: relative;
            padding-left: 30px;
            margin-top: 2rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: #e9ecef;
        }

        .timeline-step {
            position: relative;
            margin-bottom: 30px;
        }

        .timeline-step::before {
            content: '';
            position: absolute;
            left: -23px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #6c757d;
            border: 2px solid #fff;
            z-index: 2;
        }

        .timeline-step.active::before {
            background: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.2);
        }

        .timeline-step.completed::before {
            background: #198754;
        }

        .timeline-content {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            border-left: 4px solid #0d6efd;
        }

        .timeline-step.completed .timeline-content {
            border-left-color: #198754;
        }

        .timeline-step.active .timeline-content {
            background: rgba(13, 110, 253, 0.05);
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

        .order-header, .info-card, .products-section, .actions-section, .tracking-timeline {
            animation: fadeInUp 0.6s ease-out;
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 768px) {
            .order-header {
                padding: 2rem 1.5rem;
            }
            
            .order-title {
                font-size: 1.8rem;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .products-section, .actions-section, .tracking-timeline {
                padding: 2rem 1.5rem;
            }
            
            .table-custom {
                font-size: 0.9rem;
            }
        }

        @media (max-width: 576px) {
            .order-title {
                font-size: 1.5rem;
            }
            
            .section-title {
                font-size: 1.3rem;
            }
            
            .btn-confirm, .back-button {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <!-- Order Header -->
        <div class="order-header">
            <h1 class="order-title">
                <i class="bi bi-receipt"></i> Order #{{ $order->id }}
            </h1>
            <p class="order-subtitle">Track your order status and confirm delivery</p>
        </div>

        <!-- Order Information Cards -->
        <div class="info-grid">
            <div class="info-card">
                <div class="info-label">
                    <i class="bi bi-person"></i> Customer
                </div>
                <div class="info-value">{{ $order->user->username ?? 'User' }}</div>
            </div>
            
            <div class="info-card">
                <div class="info-label">
                    <i class="bi bi-truck"></i> Order Status
                </div>
                <div>
                    <span class="status-badge status-{{ str_replace(' ', '-', $order->status) }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
            </div>
            
            <div class="info-card">
                <div class="info-label">
                    <i class="bi bi-calendar"></i> Order Date
                </div>
                <div class="info-value">{{ $order->created_at->format('M d, Y h:i A') }}</div>
            </div>
            
            <div class="info-card">
                <div class="info-label">
                    <i class="bi bi-geo-alt"></i> Delivery Address
                </div>
                <div class="info-value">{{ $order->delivery_address ?? 'Not specified' }}</div>
            </div>
        </div>

        <!-- Order Tracking Timeline -->
        <div class="tracking-timeline">
            <h3 class="section-title">
                <i class="bi bi-clock-history"></i> Order Tracking
            </h3>
            <div class="timeline">
                @php
                    $steps = [
                        'confirmed' => [
                            'icon' => 'bi-check-circle', 
                            'title' => 'Order Confirmed', 
                            'description' => 'Your order has been confirmed and is being processed'
                        ],
                        'in process' => [
                            'icon' => 'bi-gear', 
                            'title' => 'In Progress', 
                            'description' => 'Supplier is preparing your order'
                        ],
                        'delivery' => [
                            'icon' => 'bi-truck', 
                            'title' => 'Out for Delivery', 
                            'description' => 'Your order is on the way to you'
                        ],
                        'completed' => [
                            'icon' => 'bi-house-check', 
                            'title' => 'Delivered', 
                            'description' => 'Order has been delivered successfully'
                        ]
                    ];
                    
                    $currentStep = array_search($order->status, array_keys($steps));
                @endphp

                @foreach($steps as $stepKey => $step)
                    @php
                        $stepIndex = array_search($stepKey, array_keys($steps));
                        $isCompleted = $stepIndex < $currentStep;
                        $isActive = $stepIndex == $currentStep;
                    @endphp
                    <div class="timeline-step {{ $isCompleted ? 'completed' : '' }} {{ $isActive ? 'active' : '' }}">
                        <div class="timeline-content">
                            <div class="d-flex align-items-start">
                                <div class="me-3">
                                    <i class="bi {{ $step['icon'] }} fs-4 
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
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Products Section -->
        <div class="products-section">
            <h3 class="section-title">
                <i class="bi bi-cart-check"></i> Order Items
            </h3>
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Unit Price (₹)</th>
                            <th>Total (₹)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $grandTotal = 0; @endphp
                        @foreach($order->orderItems as $item)
                            @php
                                $lineTotal = $item->quantity * $item->price;
                                $grandTotal += $lineTotal;
                            @endphp
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-box me-2 text-primary"></i>
                                        {{ $item->product->name ?? 'Product' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary rounded-pill">{{ $item->quantity }}</span>
                                </td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td class="fw-semibold">₹{{ number_format($lineTotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Grand Total</th>
                            <th class="text-primary">₹{{ number_format($grandTotal, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Order Actions Section -->
        <div class="actions-section">
            @if($order->status == 'delivery')
                <form action="{{ route('orders.markDelivered', $order->id) }}" method="POST" id="confirmOrderForm">
                    @csrf
                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                    <button type="submit" class="btn-confirm" id="confirmBtn">
                        <i class="bi bi-check-circle"></i> Confirm Order Received
                    </button>
                </form>

                <!-- Progress Bar -->
                <div class="progress-container mt-4" id="progressContainer">
                    <div class="progress-custom">
                        <div class="progress-bar-custom" id="progressBar">Processing...</div>
                    </div>
                </div>
            @elseif($order->status == 'completed')
                <div class="order-completed">
                    <i class="bi bi-check-circle-fill fs-2"></i>
                    <div>
                        <h5 class="mb-2">Order Completed!</h5>
                        <p class="mb-0">Your order has been successfully delivered and confirmed.</p>
                        @if($order->updated_at)
                            <small class="text-muted">Completed on: {{ $order->updated_at->format('M d, Y h:i A') }}</small>
                        @endif
                    </div>
                </div>
            @else
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    Your order is currently being processed. You'll be able to confirm receipt once it's out for delivery.
                </div>
            @endif
        </div>

        <!-- Back Button -->
        <div class="text-center">
            <a href="{{ route('user.dashboard', ['userId' => session('loginId')]) }}" class="back-button">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const confirmOrderForm = document.getElementById('confirmOrderForm');
            const progressContainer = document.getElementById('progressContainer');
            const progressBar = document.getElementById('progressBar');

            if (confirmOrderForm) {
                confirmOrderForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const btn = document.getElementById('confirmBtn');
                    btn.disabled = true;
                    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Processing...';

                    // Show progress bar
                    progressContainer.style.display = 'block';
                    progressBar.style.width = '0%';
                    progressBar.textContent = 'Processing...';

                    // Animate progress bar
                    let width = 0;
                    const interval = setInterval(() => {
                        if (width >= 100) {
                            clearInterval(interval);
                            progressBar.textContent = 'Order Confirmed!';

                            // Show success message
                            Swal.fire({
                                icon: 'success',
                                title: 'Order Confirmed!',
                                text: 'Thank you for confirming your order receipt.',
                                showConfirmButton: false,
                                timer: 1500,
                                background: '#f8f9fa',
                                customClass: {
                                    popup: 'rounded-4'
                                }
                            });

                            // Submit form after animation
                            setTimeout(() => {
                                confirmOrderForm.submit();
                            }, 1000);
                        } else {
                            width += 5;
                            progressBar.style.width = width + '%';
                            progressBar.textContent = `Processing ${width}%`;
                        }
                    }, 80);
                });
            }
        });
    </script>
</body>
</html>