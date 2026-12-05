<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Order Confirmation - Niccup</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .confirmation-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 10px 40px rgba(46, 125, 50, 0.2);
            text-align: center;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .success-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--light-green) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 8px 20px rgba(46, 125, 50, 0.3);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 8px 20px rgba(46, 125, 50, 0.3);
            }
            50% {
                box-shadow: 0 8px 30px rgba(46, 125, 50, 0.5);
            }
        }

        .success-icon i {
            font-size: 3rem;
            color: white;
        }

        .confirmation-card h3 {
            font-size: 1.75rem;
            color: var(--primary-green);
            margin-bottom: 2rem;
            font-weight: 700;
        }

        .order-details {
            text-align: left;
            background: var(--bg-green);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid rgba(46, 125, 50, 0.1);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-row span:first-child {
            color: #666;
            font-weight: 500;
        }

        .detail-row span:last-child {
            color: var(--dark-green);
            font-weight: 700;
        }

        .btn-home {
            display: inline-block;
            padding: 0.875rem 2rem;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            margin-right: 0.5rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
        }

        .btn-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
            color: white;
        }

        .btn-outline {
            display: inline-block;
            padding: 0.875rem 2rem;
            border: 2px solid var(--primary-green);
            color: var(--primary-green);
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: 0.3s;
        }

        .btn-outline:hover {
            background: var(--primary-green);
            color: white;
        }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        @media (max-width: 480px) {
            .confirmation-card {
                padding: 2rem 1.5rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn-home, .btn-outline {
                width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="confirmation-card">
        <div class="success-icon">
            <i class="bi bi-check-lg"></i>
        </div>
        <h3>Payment Successful!</h3>
        <div class="order-details">
            <div class="detail-row">
                <span>Order Number</span>
                <span>{{ $order->order_number }}</span>
            </div>
            <div class="detail-row">
                <span>Date</span>
                <span>{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="detail-row">
                <span>Payment Method</span>
                <span>{{ str_replace('_', ' ', ucfirst($order->payment_method)) }}</span>
            </div>
            <div class="detail-row">
                <span>Total Amount</span>
                <span>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="btn-group">
            <a href="{{ route('customer.products') }}" class="btn-home">
                <i class="bi bi-shop"></i> Continue Shopping
            </a>
            <a href="{{ route('customer.orders') }}" class="btn-outline">
                <i class="bi bi-receipt"></i> View Orders
            </a>
        </div>
    </div>
</body>
</html>

