@extends('components.mylayouts.layout-default')

@section('title', 'Secure Checkout - ElderEaseTT')

@section('content')

<div class="ee-checkout-hero">
    <div class="container">
        <div class="ee-checkout-hero-content">
            <span class="ee-shop-badge">Secure Checkout</span>
            <h1>Complete Your Order</h1>
            <p>
                Confirm your delivery details, review your tier discount, and pay securely with Stripe.
            </p>
        </div>
    </div>
</div>

<section class="ee-checkout-section">
    <div class="container">

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf

            <div class="row">

                {{-- Delivery Details --}}
                <div class="col-lg-8 mb-4">
                    <div class="ee-checkout-card">

                        <h2>Delivery Details</h2>
                        <p class="ee-checkout-muted">
                            Please confirm where your ElderEaseTT care supplies should be delivered.
                        </p>

                        <div class="row">

                            <div class="col-md-12 mb-3">
                                <label>Full Name</label>
                                <input type="text"
                                       name="full_name"
                                       class="form-control @error('full_name') is-invalid @enderror"
                                       value="{{ old('full_name', Auth::user()->Firstname . ' ' . Auth::user()->Lastname) }}"
                                       required>

                                @error('full_name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-12 mb-3">
                                <label>Delivery Address</label>
                                <input type="text"
                                       name="address"
                                       class="form-control @error('address') is-invalid @enderror"
                                       value="{{ old('address', Auth::user()->Home_Address) }}"
                                       placeholder="House number and street name"
                                       required>

                                @error('address')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Town / City</label>
                                <input type="text"
                                       name="city"
                                       class="form-control @error('city') is-invalid @enderror"
                                       value="{{ old('city') }}"
                                       placeholder="e.g. Chaguanas, San Fernando"
                                       required>

                                @error('city')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Phone Number</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       value="{{ old('phone', Auth::user()->Contact_Number) }}"
                                       required>

                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                        </div>

                        <div class="ee-payment-box mt-4">
                            <div class="ee-payment-icon">🏆</div>

                            <div>
                                <h4>{{ $tier['name'] }} Tier Applied</h4>

                                @if($discountRate > 0)
                                    <p>
                                        Your current tier gives you a {{ $discountRate }}% discount on this order.
                                    </p>
                                @else
                                    <p>
                                        You are currently in the Bronze tier. Keep earning points to unlock discounts.
                                    </p>
                                @endif
                            </div>
                        </div>

                        <div class="ee-payment-box mt-3">
                            <div class="ee-payment-icon">🔒</div>

                            <div>
                                <h4>Stripe Secure Payment</h4>
                                <p>
                                    After clicking the button, you will be redirected to Stripe to complete your payment safely.
                                </p>
                            </div>
                        </div>

                        <div class="ee-payment-box mt-3">
                            <div class="ee-payment-icon">📦</div>

                            <div>
                                <h4>Delivery Information</h4>
                                <p>
                                    Delivery across Trinidad and Tobago is currently free for this project prototype.
                                </p>
                            </div>
                        </div>

                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="col-lg-4">
                    <div class="ee-checkout-summary">

                        <h2>Order Summary</h2>

                        @foreach($cart as $id => $item)
                            <div class="ee-checkout-item">
                                <div>
                                    <strong>{{ $item['name'] }}</strong>
                                    <span>Qty: {{ $item['quantity'] }}</span>
                                </div>

                                <p>
                                    ${{ number_format($item['price'] * $item['quantity'], 2) }}
                                </p>
                            </div>
                        @endforeach

                        <hr>

                        <div class="ee-summary-line">
                            <span>Subtotal</span>
                            <strong>${{ number_format($subtotal, 2) }}</strong>
                        </div>

                        <div class="ee-summary-line">
                            <span>Your Tier</span>
                            <strong>{{ $tier['name'] }}</strong>
                        </div>

                        @if($discountRate > 0)
                            <div class="ee-summary-line ee-discount-line">
                                <span>Tier Discount ({{ $discountRate }}%)</span>
                                <strong>- ${{ number_format($discountAmount, 2) }}</strong>
                            </div>
                        @else
                            <div class="ee-summary-line">
                                <span>Tier Discount</span>
                                <strong>No discount yet</strong>
                            </div>
                        @endif

                        <div class="ee-summary-line">
                            <span>Delivery</span>
                            <strong class="text-success">
                                {{ $deliveryFee > 0 ? '$' . number_format($deliveryFee, 2) : 'FREE' }}
                            </strong>
                        </div>

                        <div class="ee-summary-line ee-summary-points">
                            <span>Rewards Earned</span>
                            <strong>+{{ $totalPoints }} pts</strong>
                        </div>

                        <hr>

                        <div class="ee-summary-total">
                            <span>Total</span>
                            <strong>${{ number_format($grandTotal, 2) }}</strong>
                        </div>

                        @if($discountRate > 0)
                            <div class="ee-savings-message">
                                You saved ${{ number_format($discountAmount, 2) }} with your {{ $tier['name'] }} tier.
                            </div>
                        @endif

                        <button type="submit" class="btn btn-primary btn-block ee-stripe-btn">
                            Pay with Stripe
                        </button>

                        <a href="{{ route('cart.index') }}" class="ee-back-cart-link">
                            Back to Cart
                        </a>

                    </div>
                </div>

            </div>

        </form>

    </div>
</section>

@endsection
