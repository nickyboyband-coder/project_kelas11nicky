<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Details - Niccup</title>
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

        .back-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-green);
            font-weight: 600;
            margin-bottom: 1.5rem;
            transition: 0.3s;
        }

        .back-btn:hover {
            color: var(--dark-green);
            transform: translateX(-5px);
        }

        .content-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
        }

        .section-header {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 1rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--bg-green);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
        }

        .info-label {
            font-size: 0.875rem;
            color: #666;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-weight: 600;
            color: #333;
        }

        .badge-status {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: capitalize;
        }

        .status-pending {
            background: #fff3e0;
            color: #e65100;
        }

        .status-confirmed {
            background: var(--bg-green);
            color: var(--dark-green);
        }

        .status-processing {
            background: #e3f2fd;
            color: #1565c0;
        }

        .status-completed {
            background: var(--bg-green);
            color: var(--dark-green);
        }

        .order-items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .order-items-table thead {
            background: var(--bg-green);
        }

        .order-items-table th {
            padding: 0.875rem;
            text-align: left;
            font-weight: 700;
            color: var(--dark-green);
            border-bottom: 2px solid var(--accent-green);
        }

        .order-items-table th:last-child {
            text-align: right;
        }

        .order-items-table td {
            padding: 1rem 0.875rem;
            border-bottom: 1px solid #eee;
        }

        .order-items-table td:last-child {
            text-align: right;
            font-weight: 600;
        }

        .item-row {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .item-image {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid var(--bg-green);
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background: var(--bg-green);
            border-radius: 8px;
            margin-top: 1rem;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark-green);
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

            .info-grid {
                grid-template-columns: 1fr;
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
                <a href="{{ route('customer.cart') }}" class="nav-link">
                    <i class="bi bi-cart3"></i>
                    <span>My Cart</span>
                </a>
            </li>
            <li class="nav-item">
                <a href="{{ route('customer.orders') }}" class="nav-link active">
                    <i class="bi bi-receipt"></i>
                    <span>My Orders</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h4><i class="bi bi-receipt"></i> Order Details</h4>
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

        <a href="{{ route('customer.orders') }}" class="back-btn">
            <i class="bi bi-arrow-left"></i> Back To Orders
        </a>

        <div class="content-card">
            <div class="section-header"><i class="bi bi-info-circle"></i> Order Information</div>
            <div class="info-grid">
                <div>
                    <div class="info-label">Order Number</div>
                    <div class="info-value">{{ $order->order_number }}</div>
                </div>
                <div>
                    <div class="info-label">Date Placed</div>
                    <div class="info-value">{{ $order->created_at->format('d M Y, H:i') }}</div>
                </div>
                <div>
                    <div class="info-label">Status</div>
                    <div class="info-value">
                        <span class="badge-status status-{{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </div>
                </div>
                <div>
                    <div class="info-label">Payment Method</div>
                    <div class="info-value text-uppercase">{{ str_replace('_', ' ', $order->payment_method) }}</div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="section-header"><i class="bi bi-truck"></i> Shipping Details</div>
            <div class="info-grid">
                <div>
                    <div class="info-label">Recipient Name</div>
                    <div class="info-value">{{ $order->shipping_name }}</div>
                </div>
                <div>
                    <div class="info-label">Phone Number</div>
                    <div class="info-value">{{ $order->shipping_phone }}</div>
                </div>
                <div style="grid-column: span 2;">
                    <div class="info-label">Shipping Address</div>
                    <div class="info-value">{{ $order->shipping_address }}</div>
                </div>
            </div>
        </div>

        <div class="content-card">
            <div class="section-header"><i class="bi bi-box-seam"></i> Order Items</div>
            <table class="order-items-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($order->orderItems as $item)
                        <tr>
                            <td>
                                <div class="item-row">
<img src="{{ asset('products/' . $item->product->image) }}"
                                         alt="{{ $item->product->title }}"
                                         class="item-image">
                                    <span>{{ $item->product->title }}</span>
                                </div>
                            </td>
                            <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->quantity }}</td>
                            <td>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="total-row">
                <span>Total Amount</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

