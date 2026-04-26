@extends('components.mylayouts.layout-default')

@section('content')
<div class="hero-wrap hero-bread" style="background: var(--luxury-teal); padding: 4em 0;">
    <div class="container text-center">
        <h1 style="color: var(--luxury-gold) !important; font-weight: 800;">My Shopping Cart</h1>
        <p style="color: #fff; font-weight: 600; text-transform: uppercase;">Review Your Care Supplies</p>
    </div>
</div>

<section class="ftco-section ftco-cart">
    <div class="container">
        <div class="row">
            <div class="col-md-12 ftco-animate">
                <div class="cart-list bg-white shadow-sm" style="border-radius: 15px; overflow: hidden;">
                    <table class="table">
                        <thead style="background: #f8fdfb;">
                            <tr class="text-center">
                                <th>&nbsp;</th>
                                <th>Product</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalPoints = 0; $subtotal = 0; @endphp
                            @forelse($cart as $id => $details)
                                @php
                                    $itemTotal = $details['price'] * $details['quantity'];
                                    $subtotal += $itemTotal;
                                    $totalPoints += ($details['points'] ?? 0) * $details['quantity'];
                                @endphp
                                <tr class="text-center">
                                    <td class="product-remove">
                                        <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" style="background:none; border:none; color: #ff0000; font-size: 20px;">
                                                <span class="ion-ios-close"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="product-name">
                                        <h3 style="color: var(--luxury-teal); font-weight: 700;">{{ $details['name'] }}</h3>
                                        <p class="small text-muted">Earns {{ $details['points'] ?? 0 }} Caregiver Points</p>
                                    </td>
                                    <td class="price">${{ number_format($details['price'], 2) }}</td>
                                    <td class="quantity">
                                        <div class="input-group mb-3" style="width: 100px; margin: 0 auto;">
                                            <input type="number" name="quantity" class="quantity form-control input-number" value="{{ $details['quantity'] }}" readonly style="border-radius: 8px;">
                                        </div>
                                    </td>
                                    <td class="total" style="font-weight: 800; color: var(--luxury-teal);">${{ number_format($itemTotal, 2) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-5 text-center">
                                        <h4 class="text-muted">Your cart is currently empty.</h4>
                                        <a href="{{ route('shop.index') }}" class="btn btn-primary mt-3">Go to Shop</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        @if(count($cart) > 0)
        <div class="row justify-content-end mt-5">
            <div class="col-lg-4 mt-5 cart-wrap ftco-animate">
                <div class="cart-total mb-3 p-4 bg-white shadow-sm" style="border-radius: 15px; border-top: 5px solid var(--luxury-gold);">
                    <h3 style="color: var(--luxury-teal); font-weight: 800;">Summary</h3>
                    <p class="d-flex total-price">
                        <span>Total Rewards</span>
                        <span style="color: var(--luxury-gold); font-weight: 700;">+{{ $totalPoints }} Pts</span>
                    </p>
                    <hr>
                    <p class="d-flex">
                        <span>Subtotal</span>
                        <span>${{ number_format($subtotal, 2) }}</span>
                    </p>
                    <p class="d-flex">
                        <span>Delivery (T&T)</span>
                        <span class="text-success">FREE</span>
                    </p>
                    <hr>
                    <p class="d-flex total-price">
                        <span>Order Total</span>
                        <span style="color: var(--luxury-teal); font-weight: 900;">${{ number_format($subtotal, 2) }}</span>
                    </p>
                </div>
                <p><a href="{{ route('checkout.index') }}" class="btn btn-primary py-3 px-4 w-100" style="font-size: 1.2rem; border-radius: 8px;">Proceed to Checkout</a></p>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
