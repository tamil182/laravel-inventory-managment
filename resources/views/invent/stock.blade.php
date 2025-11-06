<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Stock - Inventory</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f4f6f8;
        }

        /* Center card */
        .container {
            margin-top: 60px;
            max-width: 600px;
        }

        /* Card styling */
        .card {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.25);
        }

        /* Card header */
        .card-header {
            font-weight: bold;
            font-size: 1.4rem;
            background: linear-gradient(135deg, #0d6efd, #6610f2);
            color: white;
            text-align: center;
            letter-spacing: 0.5px;
        }

        /* Form labels and inputs */
        .form-label {
            font-weight: 500;
            color: #333;
        }
        input.form-control {
            border-radius: 12px;
            padding: 10px;
            border: 1px solid #ccc;
            transition: border 0.2s, box-shadow 0.2s;
        }
        input.form-control:focus {
            border-color: #6610f2;
            box-shadow: 0 0 8px rgba(102,16,242,0.2);
            outline: none;
        }

        /* Buttons */
        .btn {
            border-radius: 50px;
            font-weight: 500;
            padding: 0.6rem 1.5rem;
            transition: all 0.2s ease-in-out;
        }
        .btn-success {
            background: linear-gradient(135deg, #28a745, #218838);
            border: none;
        }
        .btn-success:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 20px rgba(40,167,69,0.3);
        }
        .btn-secondary {
            background: #6c757d;
            border: none;
        }
        .btn-secondary:hover {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 8px 20px rgba(108,117,125,0.3);
        }

        /* Back button */
        .back-btn {
            position: fixed;
            bottom: 20px;
            left: 20px;
            border-radius: 50px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }

        /* Responsive adjustments */
        @media (max-width: 576px) {
            .container {
                margin-top: 30px;
                padding: 0 15px;
            }
            .card-header {
                font-size: 1.2rem;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="card shadow-lg">
        <div class="card-header">
            Add Stock - {{ $product->name }}
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('invent.product.stock.update', $product->id) }}">
                @csrf
                <div class="mb-4">
                    <label for="add_stock" class="form-label">Add Quantity</label>
                    <input type="number" name="add_stock" id="add_stock" class="form-control" placeholder="Enter quantity to add" required>
                </div>
                <div class="d-flex justify-content-between">
                    <button class="btn btn-success">Update Stock</button>
                    <a href="{{ route('invent.dashboard') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<button onclick="history.back()" class="btn btn-secondary back-btn">
    ← Back
</button>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
