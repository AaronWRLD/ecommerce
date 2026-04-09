@extends('layouts.app')

@section('content')
<div class="container py-5 text-center">
    <div class="card border-0 shadow-sm p-5 mx-auto" style="max-width: 600px;">
        <div class="mb-4">
            <i class="bi bi-cart-check-fill" style="font-size: 4rem; color: #008080;"></i>
        </div>
        <h2 class="fw-bold" style="color: #008080;">Order Summary</h2>
        <p class="text-muted">Please review your order before final processing.</p>

        <hr>

        <div class="my-4 text-start">
            @php $total = 0; $totalPoints = 0; @endphp
            @foreach($cart as $id => $details)
                @php
                    $total += $details['price'] * $details['quantity'];
                    $totalPoints += $details['points'] * $details['quantity'];
                @endphp
                <div class="d-flex justify-content-between mb-2">
                    <span>{{ $details['name'] }} (x{{ $details['quantity'] }})</span>
                    <span>${{ number_format($details['price'] * $details['quantity'], 2) }}</span>
                </div>
            @endforeach
        </div>

        <hr>

        <div class="d-flex justify-content-between h5 fw-bold mb-4">
            <span>Total Earned Points:</span>
            <span class="text-success">+{{ $totalPoints }} pts</span>
        </div>

        <form action="{{ route('checkout.process') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-lg w-100 text-white fw-bold" style="background-color: #008080;">
                Confirm Order & Earn Points
            </button>
        </form>

        <a href="{{ route('cart.index') }}" class="btn btn-link mt-3 text-muted">Back to Cart</a>
    </div>
</div>
@endsection
