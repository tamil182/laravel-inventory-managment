@extends('layouts.master')

@section('title', 'View Order')

@section('content')
<div class="container py-5">
    <h1>Order #{{ $order->id }}</h1>

    <div class="mb-4">
        <p><strong>User:</strong> {{ $order->user->username ?? 'User' }}</p>
        <p><strong>Status:</strong> {{ ucfirst($order->status) }}</p>
        <p><strong>Payment Status:</strong> {{ ucfirst($order->payment_status) }}</p>
        <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
        
        <!-- Display current delivery information if available -->
        @if($order->delivery_man_name || $order->delivery_man_phone)
        <div class="mt-3 p-3 bg-light rounded">
            <h6><i class="bi bi-truck me-2"></i>Delivery Information</h6>
            @if($order->delivery_man_name)
                <p class="mb-1"><strong>Delivery Person:</strong> {{ $order->delivery_man_name }}</p>
            @endif
            @if($order->delivery_man_phone)
                <p class="mb-0"><strong>Contact Phone:</strong> {{ $order->delivery_man_phone }}</p>
            @endif
        </div>
        @endif
    </div>

    <!-- Delivery Personnel Assignment Form -->
    @if($order->status === 'confirmed' || $order->status === 'in process')
    <div class="card mt-4">
        <div class="card-header bg-warning">
            <h6 class="mb-0"><i class="bi bi-truck me-2"></i>Assign Delivery Personnel</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('orders.updateDeliveryInfo', $order->id) }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <label for="delivery_man_name" class="form-label">Delivery Person Name</label>
                        <input type="text" class="form-control" id="delivery_man_name" name="delivery_man_name" 
                               value="{{ $order->delivery_man_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="delivery_man_phone" class="form-label">Delivery Person Phone</label>
                        <input type="text" class="form-control" id="delivery_man_phone" name="delivery_man_phone" 
                               value="{{ $order->delivery_man_phone }}" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary mt-3">
                    <i class="bi bi-save me-1"></i> Update Delivery Info
                </button>
            </form>
        </div>
    </div>
    @endif

    <h4 class="mt-4">Products:</h4>
    <table class="table table-bordered mt-3">
        <thead class="table-light">
            <tr>
                <th>Product</th>
                <th>Quantity</th>
                <th>Price (₹)</th>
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
                    <td>{{ $item->product->name ?? 'Product' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->price, 2) }}</td>
                    <td>{{ number_format($lineTotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3" class="text-end">Grand Total (₹)</th>
                <th>{{ number_format($grandTotal, 2) }}</th>
            </tr>
        </tfoot>
    </table>

    <a href="{{ route('admin.orders') }}" class="btn btn-secondary mt-3">← Back to Orders</a>
</div>
@endsection