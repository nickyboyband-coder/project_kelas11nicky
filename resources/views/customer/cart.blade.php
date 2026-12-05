<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cart - Niccup</title>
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
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: 250px;
            height: 100%;
            background: linear-gradient(180deg, var(--primary-green) 0%, var(--dark-green) 100%);
            padding: 2rem 0;
            color: white;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            text-align: center;
            padding: 0 1rem 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1.5rem;
        }

        .sidebar-header h4 {
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        .sidebar-header p {
            font-size: 0.875rem;
            opacity: 0.8;
        }

        .nav-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-item {
            margin-bottom: 0.5rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem 1.5rem;
            color: white;
            text-decoration: none;
            transition: 0.3s;
            border-left: 3px solid transparent;
        }

        .nav-link:hover, .nav-link.active {
            background: rgba(255, 255, 255, 0.15);
            border-left-color: var(--accent-green);
        }

        .nav-link i {
            font-size: 1.25rem;
        }

        .main-content {
            margin-left: 250px;
            padding: 2rem;
            min-height: 100vh;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .top-bar h4 {
            color: var(--primary-green);
            font-weight: 700;
            margin: 0;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
        }

        .user-info strong {
            display: block;
            color: #333;
        }

        .logout-btn {
            background: transparent;
            border: 1px solid var(--primary-green);
            color: var(--primary-green);
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: var(--primary-green);
            color: white;
        }

        .alert-success {
            background: var(--bg-green);
            color: var(--dark-green);
            border: 1px solid var(--accent-green);
            border-radius: 10px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .cart-container {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
        }

        .cart-item {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            padding: 1.25rem;
            border: 2px solid var(--bg-green);
            border-radius: 12px;
            margin-bottom: 1rem;
            transition: 0.3s;
        }

        .cart-item:hover {
            border-color: var(--accent-green);
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.1);
        }

        .cart-item img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid var(--bg-green);
        }

        .cart-item .product-info {
            flex: 1;
        }

        .cart-item .product-title {
            font-weight: 700;
            color: #333;
            font-size: 1.1rem;
            margin-bottom: 0.25rem;
        }

        .cart-item .product-price {
            color: var(--primary-green);
            font-weight: 600;
        }

        .quantity-input {
            width: 70px !important;
            text-align: center;
        }

        .btn-remove {
            background: #ffebee;
            color: #c62828;
            border: none;
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-remove:hover {
            background: #c62828;
            color: white;
        }

        .cart-summary {
            background: var(--bg-green);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1.5rem;
        }

        .cart-summary h5 {
            color: var(--dark-green);
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            color: #555;
        }

        .summary-row.total {
            border-top: 2px solid var(--accent-green);
            margin-top: 0.5rem;
            padding-top: 1rem;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-green);
        }

        .btn-checkout {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 1.5rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .btn-checkout:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
            color: white;
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
        }

        .empty-cart i {
            font-size: 5rem;
            color: var(--accent-green);
            margin-bottom: 1rem;
        }

        .empty-cart h4 {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .btn-shop {
            display: inline-block;
            padding: 0.875rem 2rem;
            background: var(--primary-green);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-shop:hover {
            background: var(--dark-green);
            color: white;
        }

        @media (max-width: 992px) {
            .sidebar {
                width: 70px;
            }

            .sidebar-header h4, .sidebar-header p, .nav-link span {
                display: none;
            }

            .nav-link {
                justify-content: center;
                padding: 1rem;
            }

            .main-content {
                margin-left: 70px;
            }

            .cart-item {
                flex-direction: column;
                text-align: center;
            }

            .cart-item img {
                width: 120px;
                height: 120px;
            }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <h4>Agadigit Store</h4>
            <p>Customer Portal</p>
        </div>
        <ul class="nav-menu">
            <li class="nav-item">
                <a href="{{ route('customer.dashboard') }}" class="nav-link">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer.products') }}" class="nav-link">
                    <i class="bi bi-bag-check"></i>
                    <span>Browse Products</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer.cart') }}" class="nav-link active">
                    <i class="bi bi-cart3"></i>
                    <span>My Cart</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer.orders') }}" class="nav-link">
                    <i class="bi bi-receipt"></i>
                    <span>My Orders</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h4><i class="bi bi-cart3"></i> My Cart</h4>
            <div class="user-info">
                <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                <div>
                    <strong>{{ Auth::user()->name }}</strong>
                    <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert-success">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($cartItems->count() > 0)
            <div class="cart-container">
                @foreach($cartItems as $item)
                    <div class="cart-item">
<img src="{{ asset('products/' . $item->product->image) }}"
                             alt="{{ $item->product->title }}">

                        <div class="product-info">
                            <div class="product-title">{{ $item->product->title }}</div>
                            <div class="product-price">Rp {{ number_format($item->product->price, 0, ',', '.') }}</div>
                        </div>

                        <form action="{{ route('cart.update', $item->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <input type="number"
                                   name="quantity"
                                   value="{{ $item->quantity }}"
                                   min="1"
                                   class="form-control quantity-input"
                                   onchange="this.form.submit()">
                        </form>

                        <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-remove">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                @endforeach

                <div class="cart-summary">
                    <h5>Order Summary</h5>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <a href="{{ route('customer.checkout') }}" class="btn-checkout">
                        <i class="bi bi-lock"></i> Proceed to Checkout
                    </a>
                </div>
            </div>
        @else
            <div class="empty-cart">
                <i class="bi bi-cart-x"></i>
                <h4>Your cart is empty</h4>
                <a href="{{ route('customer.products') }}" class="btn-shop">
                    <i class="bi bi-bag"></i> Browse Products
                </a>
            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

