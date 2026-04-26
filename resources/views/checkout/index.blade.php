@extends('components.mylayouts.layout-default')

@section('content')
<div class="hero-wrap hero-bread" style="background: var(--luxury-teal); padding: 4em 0;">
    <div class="container text-center">
        <h1 style="color: var(--luxury-gold) !important; font-weight: 800;">Secure Checkout</h1>
        <p style="color: #fff; font-weight: 600; text-transform: uppercase;">Fast Delivery Across Trinidad & Tobago</p>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <form action="{{ route('checkout.store') }}" method="POST" class="billing-form">
            @csrf
            <div class="row">
                {{-- Delivery Details --}}
                <div class="col-xl-8 ftco-animate">
                    <h3 class="mb-4 billing-heading" style="color: var(--luxury-teal); font-weight: 800;">Delivery Address</h3>
                    <div class="row align-items-end">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Full Name</label>
                                <input type="text" class="form-control" name="full_name" value="{{ Auth::user()->Firstname }} {{ Auth::user()->Lastname }}" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <label>Street Address</label>
                                <input type="text" class="form-control" name="address" placeholder="House number and street name" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Town / City</label>
                                <input type="text" class="form-control" name="city" placeholder="e.g. Chaguanas or San Fernando" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" class="form-control" name="phone" value="{{ Auth::user()->Contact_Number }}" required>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Order Summary Sidebar --}}
                <div class="col-xl-4">
                    <div class="row mt-5 pt-3">
                        <div class="col-md-12">
                            <div class="cart-detail p-3 p-md-4 bg-white shadow-sm" style="border-radius: 15px; border-top: 5px solid var(--luxury-gold);">
                                <h3 class="billing-heading mb-4" style="color: var(--luxury-teal); font-weight: 800;">Order Summary</h3>
                                <p class="d-flex">
                                    <span>Subtotal</span>
                                    <span>${{ number_format($subtotal, 2) }}</span>
                                </p>
                                <p class="d-flex">
                                    <span>Delivery</span>
                                    <span class="text-success">FREE</span>
                                </p>
                                <hr>
                                <p class="d-flex total-price">
                                    <span>Total</span>
                                    <span style="color: var(--luxury-teal); font-weight: 900;">${{ number_format($subtotal, 2) }}</span>
                                </p>

                                <div class="loyalty-reward w-100 text-center mt-3">
                                    Total Rewards Earned: {{ $totalPoints }} Pts
                                </div>
                            </div>
                        </div>

                        <div class="col-md-12 mt-4">
                            <div class="cart-detail p-3 p-md-4 bg-white shadow-sm" style="border-radius: 15px;">
                                <h3 class="billing-heading mb-4" style="color: var(--luxury-teal); font-weight: 800;">Payment Method</h3>
                                <div class="form-group">
                                    <div class="col-md-12">
                                        <div class="radio">
                                            <label><input type="radio" name="payment" class="mr-2" checked> Cash on Delivery</label>
                                        </div>
                                    </div>
                                </div>
                                <p><button type="submit" class="btn btn-primary py-3 px-4 w-100">Place Order</button></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
