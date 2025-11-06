<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->name }} - Details</title>
    <script type="module" src="https://unpkg.com/@google/model-viewer/dist/model-viewer.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .product-card { border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.1); overflow: hidden; }
        .related-product img { height: 150px; object-fit: cover; }
        .progress { height: 25px; }
    </style>
</head>
<body>
<div class="container py-5">

    <div class="row mb-5">
        {{-- Product Image / 3D Model --}}
        <div class="col-md-5">
            @php
                $modelMap = ['Laptop'=>'Laptop.glb','Mobile'=>'Phone.glb','Mouse'=>'Computer mouse.glb','Keyboard'=>'Computer keyboard.glb','Headphones'=>'Headset.glb','Pen'=>'Pen.glb','Pencil'=>'Pencil.glb'];
                $model = $modelMap[$product->name] ?? null;
                $imageMap = ['Laptop'=>'laptop.jpeg','Mobile'=>'iphone.webp','Mouse'=>'mouse.jpeg','Keyboard'=>'keyboard.jpeg','Headphones'=>'headphone.webp','Pen'=>'1760096379_pen.jpeg','Pencil'=>'1760330033_pencil.jpeg'];
                $image = $imageMap[$product->name] ?? 'default.jpg';
            @endphp

            @if($model && file_exists(public_path('models/' . $model)))
                <model-viewer src="{{ asset('models/' . $model) }}" camera-controls auto-rotate autoplay shadow-intensity="1" exposure="1" style="width:100%; height:400px; background:linear-gradient(120deg,#f8f9fa,#e9ecef); border-radius:15px;"></model-viewer>
            @else
                <img src="{{ asset('images/' . $image) }}" class="img-fluid rounded shadow-sm" alt="{{ $product->name }}">
            @endif
        </div>

        {{-- Product Info --}}
        <div class="col-md-7">
            <h2>{{ $product->name }}</h2>
            <p class="text-muted">{{ $product->category }}</p>
            <p>{{ $product->description }}</p>

            {{-- Features --}}
            @if($product->name == 'Mobile')
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Model:</strong> Iphone 16</li>
                    <li class="list-group-item"><strong>RAM:</strong> 12GB</li>
                    <li class="list-group-item"><strong>Storage:</strong> 256GB</li>
                    <li class="list-group-item"><strong>Battery:</strong> 5000mAh</li>
                    <li class="list-group-item"><strong>Display:</strong> 6.8" AMOLED</li>
                </ul>
            @elseif($product->name == 'Laptop')
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Processor:</strong> Intel i7 12th Gen</li>
                    <li class="list-group-item"><strong>RAM:</strong> 16GB</li>
                    <li class="list-group-item"><strong>Storage:</strong> 512GB SSD</li>
                    <li class="list-group-item"><strong>Display:</strong> 15.6" Full HD</li>
                    <li class="list-group-item"><strong>Battery:</strong> 10 hrs backup</li>
                </ul>
            @elseif($product->name == 'Headphones')
                <ul class="list-group list-group-flush mb-3">
                    <li class="list-group-item"><strong>Type:</strong> Bluetooth 5.3</li>
                    <li class="list-group-item"><strong>Noise Cancellation:</strong> Active</li>
                    <li class="list-group-item"><strong>Battery Life:</strong> 30 Hours</li>
                    <li class="list-group-item"><strong>Charging:</strong> USB-C Fast Charging</li>
                </ul>
            @endif

            <p class="h4 text-primary mb-3">₹{{ number_format($product->price, 2) }}</p>

            {{-- Add to Cart / Place Order --}}
            @if(session('loginId') && session('role') == 'user')
                <form action="{{ route('orders.place', $product->id) }}" method="POST">
                    @csrf
                    <input type="number" name="quantity" value="1" min="1" class="form-control mb-2">
                    <button type="submit" class="btn btn-primary">Place Order</button>
                </form>
            @elseif(!session('loginId'))
                <p class="text-danger mt-3">Please <a href="{{ route('invent.login') }}">login</a> to place an order.</p>
            @endif

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="alert alert-success mt-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger mt-3">{{ session('error') }}</div>
            @endif

            <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">← Back</a>
        </div>
    </div>

    {{-- Order Tracking (Show all items) --}}
    @isset($order)
    <div class="mt-5">
        <h3>Order #{{ $order->id }} Status: {{ ucfirst($order->status) }}</h3>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->orderItems as $item)
                <tr>
                    <td>{{ $item->product->name ?? 'Product' }}</td>
                    <td>{{ $item->quantity }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        @if($order->status != 'confirmed')
            <p><strong>Delivery Person:</strong> {{ $order->delivery_man_name }}</p>
            <p><strong>Phone:</strong> {{ $order->delivery_man_phone }}</p>
            <p><strong>Delivery Address:</strong> {{ $order->delivery_address }}</p>
        @endif

        <div class="progress mb-3">
            @php
                $progress = match($order->status) {
                    'confirmed' => 25,
                    'processing' => 50,
                    'shifting' => 75,
                    'delivered' => 100,
                    default => 0,
                };
            @endphp
            <div class="progress-bar bg-success" style="width:{{ $progress }}%">{{ ucfirst($order->status) }}</div>
        </div>
    </div>
    @endisset

    {{-- Related Products --}}
    <hr class="my-5">
    <h4>More {{ $product->category }} Suggestions</h4>
    <div class="row row-cols-1 row-cols-md-4 g-4 mt-3">
        @foreach($relatedProducts as $related)
            @php
                $relatedImage = $imageMap[$related->name] ?? 'default.jpg';
            @endphp
            <div class="col">
                <div class="card related-product shadow-sm">
                    <img src="{{ asset('images/' . $relatedImage) }}" class="card-img-top" alt="{{ $related->name }}">
                    <div class="card-body text-center">
                        <h6 class="card-title mb-1">{{ $related->name }}</h6>
                        <p class="small text-primary mb-0">₹{{ number_format($related->price, 2) }}</p>
                        <a href="{{ route('invent.product.show', $related->id) }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <button onclick="history.back()" class="btn btn-secondary mt-4">← Back</button>

</div>
</body>
</html>
