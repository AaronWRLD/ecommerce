@extends('components.mylayouts.layout-default')

@section('title', $product->Product_Name . ' - ElderEaseTT')

@section('content')

<div class="ee-product-details-hero">
    <div class="container">
        <div class="ee-product-details-hero-content">
            <span class="ee-shop-badge">Product Details</span>
            <h1>{{ $product->Product_Name }}</h1>
            <p>
                View full product information, loyalty rewards, stock availability, and recommended care products.
            </p>
        </div>
    </div>
</div>

<section class="ee-product-details-section">
    <div class="container">

        <div class="ee-product-details-card">

            <div class="row align-items-center">

                <div class="col-lg-6 mb-4 mb-lg-0">
                    <div class="ee-product-details-image-box">
                        <img src="{{ $product->Image_Path ? asset('storage/' . $product->Image_Path) : asset('template_default/images/product-1.jpg') }}"
                             alt="{{ $product->Product_Name }}"
                             class="ee-product-details-image">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="ee-product-details-info">

                        <span class="ee-product-details-category">
                            {{ $product->Category ?? 'Medical Supply' }}
                        </span>

                        <h2>{{ $product->Product_Name }}</h2>

                        <p class="ee-product-details-price">
                            TT${{ number_format($product->Price, 2) }}
                        </p>

                        <div class="ee-product-details-rewards">
                            <span>⭐</span>
                            Earn {{ $product->Points_Value ?? floor($product->Price / 10) }} loyalty points with this item
                        </div>

                        <div class="ee-product-details-stock">
                            @if(isset($product->Stock_Count))
                                @if($product->Stock_Count > 0)
                                    <span class="ee-stock-dot"></span>
                                    <strong>In Stock</strong>
                                    <small>{{ $product->Stock_Count }} available</small>
                                @else
                                    <span class="ee-stock-dot ee-stock-dot-red"></span>
                                    <strong class="text-danger">Out of Stock</strong>
                                @endif
                            @else
                                <span class="ee-stock-dot"></span>
                                <strong>Available</strong>
                            @endif
                        </div>

                        <div class="ee-product-details-description">
                            <h5>Description</h5>
                            <p>
                                {{ $product->Description ?? 'This product is available through ElderEaseTT to support elderly care, hospice care, and caregiver needs in Trinidad and Tobago.' }}
                            </p>
                        </div>

                        <div class="ee-product-details-actions">
                            @auth
                                <form action="{{ route('cart.store') }}" method="POST">
                                    @csrf

                                    <input type="hidden" name="product_id" value="{{ $product->Product_ID }}">

                                    <button type="submit"
                                            class="btn btn-primary ee-details-cart-btn"
                                            {{ isset($product->Stock_Count) && $product->Stock_Count <= 0 ? 'disabled' : '' }}>
                                        {{ isset($product->Stock_Count) && $product->Stock_Count <= 0 ? 'Out of Stock' : 'Add to Cart' }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary ee-details-cart-btn">
                                    Login to Add to Cart
                                </a>
                            @endauth

                            <a href="{{ route('shop.index') }}" class="ee-back-shop-btn">
                                Back to Shop
                            </a>
                        </div>

                    </div>
                </div>

            </div>

        </div>

        {{-- Related Products --}}
        @if(isset($relatedProducts) && $relatedProducts->count() > 0)
            <div class="ee-related-products">

                <div class="text-center mb-4">
                    <span class="ee-shop-badge">You may also need</span>
                    <h2>Related Products</h2>
                    <p>Other products from the same category.</p>
                </div>

                <div class="row">
                    @foreach($relatedProducts as $related)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="ee-product-card">

                                <div class="ee-product-image-wrap">
                                    <a href="{{ route('shop.details', $related->Product_ID) }}">
                                        <img src="{{ $related->Image_Path ? asset('storage/' . $related->Image_Path) : asset('template_default/images/product-1.jpg') }}"
                                             alt="{{ $related->Product_Name }}"
                                             class="ee-product-image">
                                    </a>
                                </div>

                                <div class="ee-product-body">
                                    <span class="ee-product-card-category">
                                        {{ $related->Category ?? 'Medical Supply' }}
                                    </span>

                                    <h3>
                                        <a href="{{ route('shop.details', $related->Product_ID) }}">
                                            {{ $related->Product_Name }}
                                        </a>
                                    </h3>

                                    <p class="ee-product-price">
                                        TT${{ number_format($related->Price, 2) }}
                                    </p>

                                    <a href="{{ route('shop.details', $related->Product_ID) }}" class="btn btn-primary btn-block mt-3">
                                        View Product
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        @endif

        {{-- AI Recommendations --}}
        @if(isset($recommendedProducts) && $recommendedProducts->count() > 0)
            <div class="ee-related-products">

                <div class="text-center mb-4">
                    <span class="ee-shop-badge">AI Recommendations</span>
                    <h2>Recommended For You</h2>
                    <p>Based on your recent searches and product views.</p>
                </div>

                <div class="row">
                    @foreach($recommendedProducts as $recommended)
                        <div class="col-lg-3 col-md-6 mb-4">
                            <div class="ee-product-card ee-recommendation-card">

                                <div class="ee-product-image-wrap">
                                    <a href="{{ route('shop.details', $recommended->Product_ID) }}">
                                        <img src="{{ $recommended->Image_Path ? asset('storage/' . $recommended->Image_Path) : asset('template_default/images/product-1.jpg') }}"
                                             alt="{{ $recommended->Product_Name }}"
                                             class="ee-product-image">
                                    </a>

                                    <div class="ee-ai-badge">AI Pick</div>
                                </div>

                                <div class="ee-product-body">
                                    <span class="ee-product-card-category">
                                        {{ $recommended->Category ?? 'Medical Supply' }}
                                    </span>

                                    <h3>
                                        <a href="{{ route('shop.details', $recommended->Product_ID) }}">
                                            {{ $recommended->Product_Name }}
                                        </a>
                                    </h3>

                                    <p class="ee-product-price">
                                        TT${{ number_format($recommended->Price, 2) }}
                                    </p>

                                    <a href="{{ route('shop.details', $recommended->Product_ID) }}" class="btn btn-primary btn-block mt-3">
                                        View Product
                                    </a>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        @endif

    </div>
</section>

@endsection
