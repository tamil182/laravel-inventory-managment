<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Supplier Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --supplier-gradient: linear-gradient(135deg, #6f42c1, #e83e8c);
            --primary-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
        }
        
        .supplier-header {
            background: var(--supplier-gradient);
        }
        
        .supplier-badge {
            background: var(--supplier-gradient);
        }
        
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            margin-bottom: 1rem;
            border-left: 4px solid #6f42c1;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark supplier-header py-3">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-truck"></i> Supplier Dashboard
            </span>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="bi bi-person-circle me-2"></i>{{ $user->username }}
                </span>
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
        <!-- Supplier Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon me-3" style="background: var(--supplier-gradient); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-list-check"></i>
                        </div>
                        <div>
                            <h3 class="stat-number mb-0">{{ $assignedCount }}</h3>
                            <p class="stat-label mb-0">Total Assigned</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon me-3" style="background: var(--primary-gradient); width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-clock"></i>
                        </div>
                        <div>
                            <h3 class="stat-number mb-0">{{ $inProcessCount }}</h3>
                            <p class="stat-label mb-0">Pending Orders</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon me-3" style="background: #198754; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <div>
                            <h3 class="stat-number mb-0">{{ $sentCount }}</h3>
                            <p class="stat-label mb-0">Completed</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon me-3" style="background: #6c757d; width: 50px; height: 50px; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white;">
                            <i class="bi bi-building"></i>
                        </div>
                        <div>
                            <h3 class="stat-number mb-0">{{ $supplierInfo->company ?? 'N/A' }}</h3>
                            <p class="stat-label mb-0">Company</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Assigned Orders Table -->
        <div class="card">
            <div class="card-header supplier-header text-white">
                <h5 class="mb-0">
                    <i class="bi bi-list-check me-2"></i>
                    My Assigned Orders
                </h5>
            </div>
            <div class="card-body">
                @if($assignedOrders->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Order ID</th>
                                    <th>Customer</th>
                                    <th>Total Amount</th>
                                    <th>Status</th>
                                    <th>Order Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($assignedOrders as $order)
                                <tr>
                                    <td>#{{ $order->id }}</td>
                                    <td>{{ $order->user->username ?? 'Customer' }}</td>
                                    <td>₹{{ number_format($order->total_amount, 2) }}</td>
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
                                        @if($order->status == 'in process')
                                            <form action="{{ route('orders.mark-sent', $order->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    <i class="bi bi-truck me-1"></i> Mark as Sent
                                                </button>
                                            </form>
                                        @elseif($order->status == 'delivery')
                                            <span class="badge bg-info">
                                                <i class="bi bi-truck me-1"></i> Out for Delivery
                                            </span>
                                        @elseif($order->status == 'completed')
                                            <span class="badge bg-success">
                                                <i class="bi bi-check-circle me-1"></i> Completed
                                            </span>
                                        @else
                                            <span class="text-muted">Waiting for action</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-4">
                        <i class="bi bi-inbox display-1 text-muted"></i>
                        <p class="text-muted mt-3">No orders assigned to you yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>