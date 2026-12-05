<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Checkout - Green Store</title>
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
            max-width: 1100px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-green);
            font-weight: 600;
            margin-bottom: 1.5rem;
            transition: 0.3s;
        }

        .back-link:hover {
            color: var(--dark-green);
            transform: translateX(-5px);
        }

        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 2rem;
        }

        @media (max-width: 768px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-section {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-green);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--bg-green);
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--light-green);
            box-shadow: 0 0 0 4px rgba(76, 175, 80, 0.1);
        }

        .payments-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1rem;
            margin-top: 1rem;
        }

        @media (max-width: 576px) {
            .payments-methods {
                grid-template-columns: 1fr;
            }
        }

        .payment-option {
            cursor: pointer;
            position: relative;
        }

        .payment-option input {
            position: absolute;
            opacity: 0;
        }

        .payment-option > div {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.25rem 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 12px;
            transition: 0.3s;
            text-align: center;
        }

        .payment-option > div i {
            font-size: 1.75rem;
            color: var(--primary-green);
            margin-bottom: 0.5rem;
        }

        .payment-option > div span {
            font-weight: 600;
            color: #333;
        }

        .payment-option input:checked + div {
            border-color: var(--primary-green);
            background: var(--bg-green);
            box-shadow: 0 4px 12px rgba(46, 125, 50, 0.2);
        }

        .payment-option:hover > div {
            border-color: var(--accent-green);
            transform: translateY(-2px);
        }

        .order-summary {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px rgba(46, 125, 50, 0.1);
            height: fit-content;
            position: sticky;
            top: 2rem;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #eee;
            color: #555;
        }

        .summary-item span:first-child {
            flex: 1;
        }

        .summary-item span:last-child {
            font-weight: 600;
            color: #333;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 1.25rem 0;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--primary-green);
        }

        .btn-confirm {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--primary-green) 0%, var(--dark-green) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.3);
        }

        .btn-confirm:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(46, 125, 50, 0.4);
        }

        .btn-confirm:active {
            transform: translateY(0);
        }

        .empty-cart-msg {
            text-align: center;
            padding: 2rem;
            color: #666;
        }

        .alert {
            padding: 1rem;
            border-radius: 10px;
            margin-bottom: 1rem;
        }

        .alert-success {
            background: var(--bg-green);
            color: var(--dark-green);
            border: 1px solid var(--accent-green);
        }

        .alert-danger {
            background: #ffebee;
            color: #c62828;
            border: 1px solid #ef9a9a;
        }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('customer.cart') }}" class="back-link">
            <i class="bi bi-arrow-left"></i> Back To Cart
        </a>

        @if(session('error'))
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <div class="checkout-grid">
                <div class="form-section">
                    <div class="section-title">
                        <i class="bi bi-truck"></i> Shipping Information
                    </div>
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="shipping_name" class="form-control"
                        required value="{{ Auth::user()->name }}">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="shipping_phone" class="form-control"
                        required placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Shipping Address</label>
                        <textarea name="shipping_address" class="form-control" rows="4"
                        required placeholder="Complete Address including street, city, zip code"></textarea>
                    </div>

                    <div class="section-title" style="margin-top:30px">
                        <i class="bi bi-credit-card"></i> Payment Method
                    </div>
                    <div class="payments-methods">
                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="bank_transfer" required>
                            <div><i class="bi bi-bank"></i><br><span>Bank Transfer</span></div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="cod" required>
                            <div><i class="bi bi-cash"></i><br><span>COD</span></div>
                        </label>

                        <label class="payment-option">
                            <input type="radio" name="payment_method" value="e_wallet" required>
                            <div><i class="bi bi-wallet2"></i><br><span>E-Wallet</span></div>
                        </label>
                    </div>
                </div>

                <div class="order-summary">
                    <div class="section-title">Order Summary</div>
                    @forelse($cartItems as $item)
                        <div class="summary-item">
                            <span>{{ $item->product->title }} x {{ $item->quantity }}</span>
                            <span>Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}</span>
                        </div>
                    @empty
                        <div class="empty-cart-msg">
                            <i class="bi bi-cart-x"></i>
                            <p>Your cart is empty</p>
                        </div>
                    @endforelse

                    <div class="total-row">
                        <span>Total Pay</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="btn-confirm">
                        Place Order <i class="bi bi-arrow-right"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <script>
        // Payment option selection
        const paymentOptions = document.querySelectorAll('.payment-option');
        paymentOptions.forEach(option => {
            option.addEventListener('click', function() {
                paymentOptions.forEach(opt => opt.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        // Add selected class to checked option on load
        const checkedOption = document.querySelector('input[name="payment_method"]:checked');
        if (checkedOption) {
            checkedOption.closest('.payment-option').classList.add('selected');
        }
    </script>
</body>
</html>

