@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 fw-bold" style="color: #008080;">Medical Supply Catalog</h2>

    <div class="row">
        @foreach($products as $product)
            <div class="col-md-4 mb-4">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="https://via.placeholder.com/300x200?text={{ urlencode($product->Product_Name) }}" class="card-img-top">

                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $product->Product_Name }}</h5>
                        <p class="card-text text-muted small">{{ $product->Description }}</p>

                        <div class="d-flex justify-content-between align-items-center">
                            <span class="h5 mb-0 text-dark">${{ number_format($product->Price, 2) }}</span>
                            <span class="badge bg-success">+{{ $product->Points_Value }} Points</span>
                        </div>
                    </div>

                    <div class="card-footer bg-white border-0 pb-3">
                        <a href="{{ route('cart.addfromstorepage', $product->Product_ID) }}" class="btn w-100 text-white fw-bold" style="background-color: #008080;">
                            Add to Cart
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
