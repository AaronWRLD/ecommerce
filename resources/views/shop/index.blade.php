@extends('components.mylayouts.layout-default')

@section('content')
    <div class="hero-wrap hero-bread" style="background: linear-gradient(rgba(0, 77, 64, 0.9), rgba(0, 77, 64, 0.9)); padding: 4em 0;">
        <div class="container text-center">
            <h1 style="color: white !important;">Medical Catalog</h1>
        </div>
    </div>

    <section class="ftco-section bg-light">
        <div class="container">
            <div class="row">

                {{-- Sidebar --}}
                <div class="col-md-3">
                    <form action="{{ route('shop.index') }}" method="GET" class="p-4 bg-white border rounded ftco-animate">
                        <h6 class="font-weight-bold" style="color: var(--luxury-teal);">Search</h6>
                        <input type="text" name="search" class="form-control mb-4" placeholder="Wheelchairs..." value="{{ request('search') }}">

                        <h6 class="font-weight-bold" style="color: var(--luxury-teal);">Sort By</h6>
                        <select name="sort" class="form-control mb-4" onchange="this.form.submit()">
                            <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low-High</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High-Low</option>
                        </select>
                        <button type="submit" class="btn btn-primary btn-block">Apply</button>
                    </form>
                </div>

                {{-- Products --}}
                <div class="col-md-9">
                    <div class="row">
                        @forelse($products as $product)
                            <div class="col-md-4 mb-4 ftco-animate">
                                <div class="p-3 bg-white border rounded text-center h-100 d-flex flex-column">
                                    <div class="loyalty-reward">
                                        Earn {{ floor($product->Price / 10) }} Pts
                                    </div>

                                    <a href="{{ route('shop.details', $product->Product_ID) }}">
                                        <img class="img-fluid my-3"
                                             src="{{ $product->Image_Path ? asset('storage/' . $product->Image_Path) : asset('template_default/images/product-1.jpg') }}"
                                             style="height: 180px; object-fit: cover; border-radius: 5px;">
                                    </a>

                                    <h6 class="font-weight-bold mt-auto">{{ $product->Product_Name }}</h6>
                                    <p class="h5" style="color: var(--luxury-teal); font-weight: 800;">${{ number_format($product->Price, 2) }}</p>

                                    <form action="{{ route('cart.store') }}" method="POST" class="mt-2">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->Product_ID }}">
                                        <button type="submit" class="btn btn-primary btn-sm btn-block">Add to Cart</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <h3 class="text-muted">No products found.</h3>
                            </div>
                        @endforelse
                    </div>

                    <div class="row mt-5">
                        <div class="col text-center">
                            {{ $products->appends(request()->query())->links() }}
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
