@extends('components.mylayouts.layout-default')

@section('title', 'My Cart - ElderEaseTT')

@section('content')

<div class="ee-cart-hero">
    <div class="container">
        <div class="ee-cart-hero-content">
            <span class="ee-shop-badge">Shopping Cart</span>
            <h1>Review Your Care Supplies</h1>
            <p>
                Check your selected elderly and hospice care products before continuing to checkout.
            </p>
        </div>
    </div>
</div>

<section class="ee-cart-section">
    <div class="container">

        @php
            $subtotal = 0;
            $totalPoints = 0;
            $itemCount = 0;
        @endphp

        @foreach($cart as $id => $details)
            @php
                $itemTotal = $details['price'] * $details['quantity'];
                $subtotal += $itemTotal;
                $totalPoints += ($details['points'] ?? 0) * $details['quantity'];
                $itemCount += $details['quantity'];
            @endphp
        @endforeach

        @if(count($cart) > 0)

            <div class="row">

                <div class="col-lg-8 mb-4">
                    <div class="ee-cart-list">

                        <div class="ee-cart-list-header">
                            <div>
                                <h2>Cart Items</h2>
                                <p>{{ $itemCount }} item{{ $itemCount > 1 ? 's' : '' }} in your cart</p>
                            </div>

                            <form action="{{ route('cart.clear') }}" method="POST"
                                  onsubmit="return confirm('Are you sure you want to clear your cart?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="ee-clear-cart-btn">
                                    Clear Cart
                                </button>
                            </form>
                        </div>

                        @foreach($cart as $id => $details)
                            @php
                                $itemTotal = $details['price'] * $details['quantity'];
                                $imagePath = $details['image'] ?? null;

                                if ($imagePath && str_starts_with($imagePath, 'template_default')) {
                                    $imageUrl = asset($imagePath);
                                } elseif ($imagePath) {
                                    $imageUrl = asset('storage/' . $imagePath);
                                } else {
                                    $imageUrl = asset('template_default/images/product-1.jpg');
                                }
                            @endphp

                            <div class="ee-cart-item">

                                <div class="ee-cart-image-box">
                                    <img src="{{ $imageUrl }}" alt="{{ $details['name'] }}" class="ee-cart-image">
                                </div>

                                <div class="ee-cart-content">
                                    <span class="ee-cart-category">
                                        {{ $details['category'] ?? 'Medical Supply' }}
                                    </span>

                                    <h3>{{ $details['name'] }}</h3>

                                    <p class="ee-cart-reward">
                                        Earns {{ $details['points'] ?? 0 }} points each
                                    </p>

                                    <div class="ee-cart-mobile-price">
                                        ${{ number_format($details['price'], 2) }} each
                                    </div>
                                </div>

                                <div class="ee-cart-price">
                                    <span>Price</span>
                                    <strong>${{ number_format($details['price'], 2) }}</strong>
                                </div>

                                <div class="ee-cart-quantity">
                                    <span>Qty</span>

                                    <form action="{{ route('cart.update') }}" method="POST" class="ee-quantity-form">
                                        @csrf
                                        @method('PUT')

                                        <input type="hidden" name="id" value="{{ $id }}">

                                        <input type="number"
                                               name="quantity"
                                               min="1"
                                               value="{{ $details['quantity'] }}"
                                               class="ee-quantity-input">

                                        <button type="submit" class="ee-update-cart-btn">
                                            Update
                                        </button>
                                    </form>
                                </div>

                                <div class="ee-cart-total">
                                    <span>Total</span>
                                    <strong>${{ number_format($itemTotal, 2) }}</strong>
                                </div>

                                <div class="ee-cart-remove">
                                    <form action="{{ route('cart.destroy', $id) }}" method="POST"
                                          onsubmit="return confirm('Remove this item from your cart?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="ee-remove-btn">
                                            ×
                                        </button>
                                    </form>
                                </div>

                            </div>
                        @endforeach

                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="ee-cart-summary">

                        <h2>Order Summary</h2>

                        <div class="ee-summary-line">
                            <span>Items</span>
                            <strong>{{ $itemCount }}</strong>
                        </div>

                        <div class="ee-summary-line">
                            <span>Subtotal</span>
                            <strong>${{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="ee-summary-line">
                            <span>Delivery</span>
                            <strong class="text-success">FREE</strong>
                        </div>

                        <div class="ee-summary-line ee-summary-points">
                            <span>Rewards Earned</span>
                            <strong>+{{ $totalPoints }} pts</strong>
                        </div>

                        <hr>

                        <div class="ee-summary-total">
                            <span>Total</span>
                            <strong>${{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-block ee-checkout-btn">
                            Proceed to Checkout
                        </a>

                        <a href="{{ route('shop.index') }}" class="ee-continue-shopping">
                            Continue Shopping
                        </a>

                    </div>
                </div>

            </div>

        @else

            <div class="ee-empty-cart">
                <div class="ee-empty-cart-icon">🛒</div>
                <h2>Your cart is empty</h2>
                <p>
                    Browse the ElderEaseTT catalog and add care products to your cart.
                </p>

                <a href="{{ route('shop.index') }}" class="btn btn-primary px-5 py-3">
                    Go to Shop
                </a>
            </div>

        @endif

    </div>
</section>

@endsection
