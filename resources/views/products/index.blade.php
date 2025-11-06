<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Product List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            background: #f8f9fa;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .card-header {
            background: #0d6efd;
            color: #fff;
            font-weight: 500;
            font-size: 1.25rem;
            border-top-left-radius: 12px;
            border-top-right-radius: 12px;
        }
        .btn-success { background: #198754; border: none; }
        .btn-success:hover { background: #157347; }
        .btn-primary { background: #0d6efd; border: none; }
        .btn-primary:hover { background: #0b5ed7; }
        .btn-warning { background: #ffc107; border: none; color: #212529; }
        .btn-warning:hover { background: #e0a800; }
        .btn-danger { background: #dc3545; border: none; }
        .btn-danger:hover { background: #bb2d3b; }
        table thead th { vertical-align: middle; }
        table tbody tr:hover { background-color: #f1f3f5; }
    </style>
</head>
<body class="p-4">

<div class="container">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span>Product List</span>
            <a href="{{ route('invent.product.create') }}" class="btn btn-success btn-sm">+ Add Product</a>
        </div>
        <div class="card-body">

            {{-- Success message --}}
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover bg-white align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Individual Price (₹)</th>
                            <th>Stock</th>
                            <th>Total Value (₹)</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(isset($products) && $products->count() > 0)
                            @foreach($products as $p)
                                <tr>
                                    <td>{{ $p->id }}</td>
                                    <td>{{ $p->name }}</td>
                                    <td>₹{{ number_format($p->price, 2) }}</td>
                                    <td>{{ $p->stock }}</td>
                                    <td>
                                        <strong class="text-success">₹{{ number_format($p->price * $p->stock, 2) }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('invent.product.edit', $p->id) }}" class="btn btn-sm btn-primary">Edit</a>
                                        {{-- DELETE FORM --}}
                                        <form action="{{ route('invent.product.delete', $p->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                        </form>
                                        <a href="{{ route('invent.product.stock', $p->id) }}" class="btn btn-sm btn-warning">Add Stock</a>
                                    </td>
                                </tr>
                            @endforeach

                            {{-- Grand Total Row --}}
                            <tr class="table-light fw-bold">
                                <td colspan="4" class="text-end">Grand Total:</td>
                                <td class="text-success">
                                    ₹{{ number_format($products->sum(fn($p) => $p->price * $p->stock), 2) }}
                                </td>
                                <td></td>
                            </tr>

                        @else
                            <tr>
                                <td colspan="6" class="text-center">No products found</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
{{-- BACK BUTTON --}}
    <div class="text-center mt-4">
        <a href="{{ route('invent.dashboard') }}" class="btn btn-outline-primary px-4 py-2 rounded-pill shadow-sm">
            ⬅ Back to Dashboard
        </a>
    </div>

</body>
</html>
