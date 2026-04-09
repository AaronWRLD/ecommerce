@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4" style="color: #008080;">Your Shopping Cart</h2>

    @if(session('cart'))
        <div class="table-responsive shadow-sm rounded">
            <table class="table align-middle bg-white">
                <thead class="text-white" style="background-color: #008080;">
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                        <th>Points Earned</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; $totalPoints = 0; @endphp
                    @foreach(session('cart') as $id => $details)
                        @php
                            $total += $details['price'] * $details['quantity'];
                            $totalPoints += $details['points'] * $details['quantity'];
                        @endphp
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img src="{{ $details['image'] }}" width="50" height="50" class="rounded me-3">
                                    <span class="fw-bold">{{ $details['name'] }}</span>
                                </div>
                            </td>
                            <td>${{ number_format($details['price'], 2) }}</td>
                            <td>{{ $details['quantity'] }}</td>
                            <td>${{ number_format($details['price'] * $details['quantity'], 2) }}</td>
                            <td class="text-success fw-bold">+{{ $details['points'] * $details['quantity'] }}</td>
                            <td>
                                <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Remove</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="row mt-4 justify-content-end">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm p-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span>Total Cost:</span>
                        <span class="h5 mb-0">${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>Total Points to Earn:</span>
                        <span class="h5 mb-0 text-success">{{ $totalPoints }} pts</span>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="btn text-white fw-bold" style="background-color: #008080;">
                        Proceed to Checkout
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="text-center py-5">
            <h4>Your cart is empty!</h4>
            <a href="{{ route('shop.index') }}" class="btn text-white mt-3" style="background-color: #008080;">Go to Shop</a>
        </div>
    @endif
</div>
@endsection
