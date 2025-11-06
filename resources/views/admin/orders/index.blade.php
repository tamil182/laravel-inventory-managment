@extends('layouts.master')

@section('title', 'All Orders')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">📦 Orders</h1>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Products (Qty)</th>
                <th>Total Quantity</th>
                <th>Total Amount (₹)</th>
                <th>Status</th>
                <th>Payment</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $index => $order)
                @php
                    // Total quantity and total amount calculation
                    $totalQty = $order->orderItems->sum('quantity');
                    $totalAmount = $order->orderItems->sum(fn($i) => $i->price * $i->quantity);
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                                        <td>
                        <ul class="mb-0">
                            @foreach($order->orderItems as $item)
                                <li>
                                    {{ $item->product->name ?? 'Product' }} 
                                    x {{ $item->quantity }}  {{-- ✅ correct quantity --}}
                                    (₹{{ number_format($item->quantity * $item->price, 2) }}) {{-- total for that item --}}
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td>{{ $order->orderItems->sum('quantity') }}</td>
                    <td>₹{{ number_format($order->orderItems->sum(fn($i) => $i->quantity * $i->price), 2) }}</td>

                    <td>{{ $totalQty }}</td>
                    <td>₹{{ number_format($totalAmount, 2) }}</td>
                    <td>{{ ucfirst($order->status) }}</td>
                    <td>{{ ucfirst($order->payment_status) }}</td>
                    <td>
                        <a href="{{ route('admin.orders.view', $order->id) }}" class="btn btn-primary btn-sm">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
