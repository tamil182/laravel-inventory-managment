<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Product - Inventory Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ===== CSS Variables ===== */
        :root {
            --primary-gradient: linear-gradient(135deg, #0d6efd, #6610f2);
            --secondary-gradient: linear-gradient(135deg, #ff7e5f, #feb47b);
            --success-gradient: linear-gradient(135deg, #20c997, #198754);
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
            max-width: 800px;
        }

        /* ===== Header Section ===== */
        .page-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-top: 2rem;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 700;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .page-subtitle {
            color: #6c757d;
            font-size: 1.1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        /* ===== Form Card ===== */
        .form-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            padding: 3rem;
            margin-bottom: 3rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .form-card:hover {
            box-shadow: var(--hover-shadow);
            transform: translateY(-5px);
        }

        /* ===== Form Styles ===== */
        .form-group {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label i {
            color: #6610f2;
            font-size: 1.1rem;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        .form-control:focus {
            border-color: #6610f2;
            box-shadow: 0 0 0 3px rgba(102, 16, 242, 0.1);
            outline: none;
            transform: translateY(-2px);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        /* ===== File Input Styling ===== */
        .file-input-container {
            position: relative;
        }

        .file-input-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 12px 16px;
            background: #f8f9fa;
            border: 2px dashed #dee2e6;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-input-label:hover {
            border-color: #6610f2;
            background: rgba(102, 16, 242, 0.05);
        }

        .file-input {
            position: absolute;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
        }

        /* ===== Button Styles ===== */
        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-top: 2rem;
            flex-wrap: wrap;
        }

        .btn-submit {
            background: var(--success-gradient);
            color: white;
            border: none;
            border-radius: 12px;
            padding: 14px 35px;
            font-size: 1.1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 8px 20px rgba(32, 201, 151, 0.3);
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #198754, #20c997);
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(32, 201, 151, 0.4);
            color: white;
        }

        .btn-back {
            background: white;
            color: #0d6efd;
            border: 2px solid #0d6efd;
            border-radius: 12px;
            padding: 14px 35px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.2);
        }

        .btn-back:hover {
            background: #0d6efd;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(13, 110, 253, 0.3);
        }

        /* ===== Alert Styles ===== */
        .alert {
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            margin-bottom: 2rem;
            border: none;
            animation: slideIn 0.5s ease-out;
        }

        .alert-success {
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
            border: 1px solid rgba(25, 135, 84, 0.2);
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.1);
            color: #dc3545;
            border: 1px solid rgba(220, 53, 69, 0.2);
        }

        .alert-danger ul {
            margin-bottom: 0;
        }

        /* ===== Animations ===== */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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

        .form-card {
            animation: fadeInUp 0.6s ease-out;
        }

        /* ===== Form Validation Styles ===== */
        .is-invalid {
            border-color: #dc3545 !important;
            box-shadow: 0 0 0 3px rgba(220, 53, 69, 0.1) !important;
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* ===== Responsive Design ===== */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
            }
            
            .page-title {
                font-size: 2rem;
            }
            
            .form-card {
                padding: 2rem 1.5rem;
            }
            
            .btn-group {
                flex-direction: column;
            }
            
            .btn-submit, .btn-back {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 1.8rem;
            }
            
            .form-card {
                padding: 1.5rem;
            }
            
            .page-header {
                margin-bottom: 2rem;
            }
        }

        /* ===== Loading State ===== */
        .btn-loading {
            position: relative;
            color: transparent;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid transparent;
            border-top: 2px solid #fff;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <!-- Page Header -->
    <div class="page-header">
        <h1 class="page-title">
            <i class="bi bi-plus-circle"></i> Add New Product
        </h1>
        <p class="page-subtitle">Fill in the product details below to add a new item to your inventory</p>
    </div>

    <!-- Success or Error Messages -->
    @if(session('success'))
        <div class="alert alert-success">
            <i class="bi bi-check-circle-fill fs-4"></i>
            <div>
                <strong>Success!</strong> {{ session('success') }}
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <div>
                <strong>Please fix the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- Form Card -->
    <div class="form-card">
        <form action="{{ route('invent.product.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
            @csrf

            <!-- Product Name -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-tag"></i> Product Name
                </label>
                <input type="text" name="product_name" class="form-control @error('product_name') is-invalid @enderror" 
                       placeholder="Enter product name" required value="{{ old('product_name') }}">
                @error('product_name')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Category -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-grid"></i> Category
                </label>
                <input type="text" name="category" class="form-control @error('category') is-invalid @enderror" 
                       placeholder="e.g. Electronics, Stationery, Clothing" required value="{{ old('category') }}">
                @error('category')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Description -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-text-paragraph"></i> Description
                </label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                          rows="3" placeholder="Enter product description...">{{ old('description') }}</textarea>
                @error('description')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Price and Stock Row -->
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-currency-rupee"></i> Price (₹)
                        </label>
                        <input type="number" step="0.01" name="price" class="form-control @error('price') is-invalid @enderror" 
                               placeholder="0.00" required value="{{ old('price') }}">
                        @error('price')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label class="form-label">
                            <i class="bi bi-box"></i> Stock Quantity
                        </label>
                        <input type="number" name="stock" class="form-control @error('stock ') is-invalid @enderror" 
                               placeholder="0" required value="{{ old('stock') }}">
                        @error('stock')
                            <div class="invalid-feedback">
                                <i class="bi bi-exclamation-circle"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Product Image -->
            <div class="form-group">
                <label class="form-label">
                    <i class="bi bi-image"></i> Product Image
                </label>
                <div class="file-input-container">
                    <label class="file-input-label">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span id="imageFileName">Choose product image...</span>
                    </label>
                    <input type="file" name="image" class="file-input @error('image') is-invalid @enderror" 
                           accept="image/*" required id="imageInput">
                </div>
                @error('image')
                    <div class="invalid-feedback">
                        <i class="bi bi-exclamation-circle"></i> {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="btn-group">
                <button type="submit" class="btn-submit" id="submitBtn">
                    <i class="bi bi-plus-circle"></i> Add Product
                </button>
                <a href="{{ route('invent.dashboard') }}" class="btn-back">
                    <i class="bi bi-arrow-left"></i> Back to Dashboard
                </a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // File input display
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const fileName = e.target.files[0]?.name || 'Choose product image...';
        document.getElementById('imageFileName').textContent = fileName;
    });

    // Form submission loading state
    document.getElementById('productForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.classList.add('btn-loading');
        btn.disabled = true;
        btn.innerHTML = '<i class="bi bi-plus-circle"></i> Adding Product...';
    });

    // Real-time validation
    const inputs = document.querySelectorAll('.form-control');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            if (this.value.trim() === '' && this.hasAttribute('required')) {
                this.classList.add('is-invalid');
            } else {
                this.classList.remove('is-invalid');
            }
        });

        input.addEventListener('input', function() {
            if (this.value.trim() !== '') {
                this.classList.remove('is-invalid');
            }
        });
    });

    // Price validation
    const priceInput = document.querySelector('input[name="price"]');
    priceInput.addEventListener('blur', function() {
        if (this.value && parseFloat(this.value) <= 0) {
            this.classList.add('is-invalid');
        }
    });

    // Stock validation
    const stockInput = document.querySelector('input[name="stock"]');
    if (stockInput) {
        stockInput.addEventListener('blur', function() {
            if (this.value && parseInt(this.value) < 0) {
                this.classList.add('is-invalid');
            }
        });
    }
</script>

</body>
</html>