<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Details - Agadigit Store Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary-green: #2e7d32;
            --light-green: #4caf50;
            --dark-green: #1b5e20;
            --accent-green: #81c784;
            --bg-green: #e8f5e9;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.25rem;
            background: white;
            color: var(--primary-green);
            border: 2px solid var(--primary-green);
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
            margin-bottom: 1.5rem;
        }

        .btn-back:hover {
            background: var(--primary-green);
            color: white;
        }

        .card {
            background: white;
            border-radius: 16px;
            border: none;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
            overflow: hidden;
        }

        .card-body {
            padding: 2rem;
        }

        .product-image {
            width: 100%;
            height: 350px;
            object-fit: cover;
            border-radius: 12px;
            border: 3px solid var(--bg-green);
        }

        .product-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--dark-green);
            margin-bottom: 1rem;
        }

        .product-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 1rem;
        }

        .product-description {
            color: #555;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .product-stock {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: var(--bg-green);
            color: var(--dark-green);
            border-radius: 20px;
            font-weight: 600;
        }

        .divider {
            height: 2px;
            background: var(--bg-green);
            margin: 1.5rem 0;
        }

        @media (max-width: 768px) {
            .product-image {
                height: 250px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('products.index') }}" class="btn-back">
            <i class="bi bi-arrow-left"></i> Back to Products
        </a>

        <div class="row">
            <div class="col-md-5 mb-4">
                <div class="card">
                    <div class="card-body">
<img src="{{ asset('products/' . $product->image) }}" 
                             class="product-image" 
                             alt="{{ $product->title }}">
                    </div>
                </div>
            </div>
            <div class="col-md-7">
                <div class="card">
                    <div class="card-body">
                        <h2 class="product-title">{{ $product->title }}</h2>
                        <div class="divider"></div>
                        <div class="product-price">
                            <i class="bi bi-currency-dollar"></i> 
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </div>
                        <div class="product-description">
                            <strong>Description:</strong><br>
                            {!! $product->description !!}
                        </div>
                        <div class="divider"></div>
                        <div class="product-stock">
                            <i class="bi bi-box-seam"></i> Stock: {{ $product->stock }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

