@extends('components.mylayouts.layout-default')

@section('title', 'Shop - ElderEaseTT')

@section('content')

<div class="ee-shop-hero">
    <div class="container">
        <div class="ee-shop-hero-content">
            <span class="ee-shop-badge">ElderEaseTT Catalog</span>
            <h1>Shop Elderly & Hospice Care Products</h1>
            <p>
                Browse trusted care products for families and caregivers across Trinidad and Tobago.
            </p>
        </div>
    </div>
</div>

<section class="ee-shop-section">
    <div class="container">

        {{-- Shop Toolbar --}}
        <div class="ee-shop-toolbar">
            <h2>Medical Supplies Catalog</h2>
            <p>Search, filter, and browse products available through ElderEaseTT.</p>

            <form action="{{ route('shop.index') }}" method="GET" class="ee-shop-filter-form">

                <div class="ee-filter-group">
                    <label>Search Products</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search wheelchair, bed, wound care..."
                           value="{{ request('search') }}">
                </div>

                <div class="ee-filter-group">
                    <label>Category</label>
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>

                        @if(isset($categories))
                            @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <div class="ee-filter-group">
                    <label>Sort By</label>
                    <select name="sort" class="form-control">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Newest</option>
                        <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name_az" {{ request('sort') == 'name_az' ? 'selected' : '' }}>Name: A to Z</option>
                    </select>
                </div>

                <div class="ee-filter-actions">
                    <button type="submit" class="btn btn-primary">
                        Apply
                    </button>

                    <a href="{{ route('shop.index') }}" class="ee-clear-filter">
                        Clear
                    </a>
                </div>

            </form>
        </div>

        {{-- Active Filters --}}
        @if(request('search') || request('category') || request('sort'))
            <div class="ee-active-filters">
                <span>Active filters:</span>

                @if(request('search'))
                    <strong>Search: {{ request('search') }}</strong>
                @endif

                @if(request('category'))
                    <strong>Category: {{ request('category') }}</strong>
                @endif

                @if(request('sort'))
                    <strong>Sort: {{ request('sort') }}</strong>
                @endif
            </div>
        @endif

        {{-- AI Recommendations --}}
        @if(isset($recommendedProducts) && $recommendedProducts->count() > 0)
            <div class="ee-recommendation-section mb-5">

                <div class="ee-recommendation-header">
                    <div>
                        <span class="ee-shop-badge">AI Recommendations</span>
                        <h2>Recommended For You</h2>
                        <p>
                            Suggestions based on your searches, viewed products, and browsing categories.
                        </p>
                    </div>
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

                                    <p class="ee-product-card-description">
                                        {{ \Illuminate\Support\Str::limit($recommended->Description ?? 'Recommended care product available through ElderEaseTT.', 70) }}
                                    </p>

                                    <div class="ee-product-bottom">
                                        <p class="ee-product-price">
                                            TT${{ number_format($recommended->Price, 2) }}
                                        </p>

                                        <a href="{{ route('shop.details', $recommended->Product_ID) }}" class="ee-view-link">
                                            View
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        @endif

        {{-- Product Grid --}}
        <div class="row">
            @forelse($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="ee-product-card">

                        <div class="ee-product-image-wrap">
                            <a href="{{ route('shop.details', $product->Product_ID) }}">
                                <img src="{{ $product->Image_Path ? asset('storage/' . $product->Image_Path) : asset('template_default/images/product-1.jpg') }}"
                                     alt="{{ $product->Product_Name }}"
                                     class="ee-product-image">
                            </a>

                            <div class="ee-product-points-badge">
                                Earn {{ $product->Points_Value ?? floor($product->Price / 10) }} pts
                            </div>

                            @if(isset($product->Stock_Count))
                                @if($product->Stock_Count > 0)
                                    <div class="ee-stock-badge in-stock">
                                        In Stock
                                    </div>
                                @else
                                    <div class="ee-stock-badge out-stock">
                                        Out
                                    </div>
                                @endif
                            @endif
                        </div>

                        <div class="ee-product-body">
                            <span class="ee-product-card-category">
                                {{ $product->Category ?? 'Medical Supply' }}
                            </span>

                            <h3>
                                <a href="{{ route('shop.details', $product->Product_ID) }}">
                                    {{ $product->Product_Name }}
                                </a>
                            </h3>

                            <p class="ee-product-card-description">
                                {{ \Illuminate\Support\Str::limit($product->Description ?? 'Care product available through ElderEaseTT.', 80) }}
                            </p>

                            <div class="ee-product-bottom">
                                <p class="ee-product-price">
                                    TT${{ number_format($product->Price, 2) }}
                                </p>

                                <a href="{{ route('shop.details', $product->Product_ID) }}" class="ee-view-link">
                                    View
                                </a>
                            </div>

                            @auth
                                <form action="{{ route('cart.store') }}" method="POST" class="mt-3">
                                    @csrf

                                    <input type="hidden" name="product_id" value="{{ $product->Product_ID }}">

                                    <button type="submit"
                                            class="btn btn-primary btn-block"
                                            {{ isset($product->Stock_Count) && $product->Stock_Count <= 0 ? 'disabled' : '' }}>
                                        {{ isset($product->Stock_Count) && $product->Stock_Count <= 0 ? 'Out of Stock' : 'Add to Cart' }}
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-block mt-3">
                                    Login to Add
                                </a>
                            @endauth

                        </div>

                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="ee-empty-products">
                        <h3>No products found</h3>
                        <p>Try changing your search or filter options.</p>

                        <a href="{{ route('shop.index') }}" class="btn btn-primary">
                            Reset Filters
                        </a>
                    </div>
                </div>
            @endforelse
        </div>

        <div class="ee-pagination-wrap">
            {{ $products->links() }}
        </div>

    </div>
</section>

@endsection
