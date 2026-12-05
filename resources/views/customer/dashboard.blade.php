<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Dashboard - Niccup</title>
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

        .welcome-card {
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
            border-radius: 20px;
            padding: 2.5rem;
            color: white;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(46, 125, 50, 0.3);
            position: relative;
            overflow: hidden;
        }

        .welcome-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 300px;
            height: 300px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .welcome-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .welcome-card p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        .quick-actions {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .action-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1.25rem;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
            transition: 0.3s;
            text-decoration: none;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(46, 125, 50, 0.2);
        }

        .action-icon {
            width: 60px;
            height: 60px;
            background: var(--bg-green);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .action-icon i {
            font-size: 1.75rem;
            color: var(--primary-green);
        }

        .action-content h5 {
            color: #333;
            font-weight: 700;
            margin-bottom: 0.25rem;
        }

        .action-content p {
            color: #666;
            font-size: 0.875rem;
            margin: 0;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(46, 125, 50, 0.15);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            background: var(--bg-green);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }

        .stat-icon i {
            font-size: 1.5rem;
            color: var(--primary-green);
        }

        .stat-card h4 {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 0.25rem;
        }

        .stat-card p {
            color: #666;
            font-size: 0.875rem;
            margin: 0;
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

            .welcome-card h3 {
                font-size: 1.5rem;
            }

            .quick-actions {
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
                <a href="{{ route('customer.dashboard') }}" class="nav-link active">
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
                <a href="{{ route('customer.orders') }}" class="nav-link">
                    <i class="bi bi-receipt"></i>
                    <span>My Orders</span>
                </a>
            </li>
        </ul>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h4><i class="bi bi-speedometer2"></i> Dashboard</h4>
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

        <div class="welcome-card">
            <h3>Welcome, {{ Auth::user()->name }}! 🌿</h3>
            <p>Discover our fresh products and start shopping today!</p>
        </div>

        <h5 style="color: var(--dark-green); margin-bottom: 1rem; font-weight: 700;">Quick Actions</h5>
        <div class="quick-actions">
            <a href="{{ route('customer.products') }}" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-bag-check"></i>
                </div>
                <div class="action-content">
                    <h5>Browse Products</h5>
                    <p>Explore our latest collection</p>
                </div>
            </a>

            <a href="{{ route('customer.cart') }}" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-cart3"></i>
                </div>
                <div class="action-content">
                    <h5>My Cart</h5>
                    <p>View and manage your cart items</p>
                </div>
            </a>

            <a href="{{ route('customer.orders') }}" class="action-card">
                <div class="action-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <div class="action-content">
                    <h5>My Orders</h5>
                    <p>Track your order history</p>
                </div>
            </a>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <h4>{{ \App\Models\Product::count() }}</h4>
                <p>Available Products</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-cart-check"></i>
                </div>
                <h4>{{ \App\Models\Order::where('user_id', Auth::id())->count() }}</h4>
                <p>Total Orders</p>
            </div>
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-cart3"></i>
                </div>
                <h4>{{ \App\Models\Cart::where('user_id', Auth::id())->count() }}</h4>
                <p>Cart Items</p>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

