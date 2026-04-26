@extends('components.mylayouts.layout-default')

@section('content')
    {{-- Hero Section --}}
    <div class="hero-wrap hero-bread" style="background: linear-gradient(135deg, var(--luxury-teal) 0%, #00221c 100%); padding: 10em 0;">
        <div class="container text-center ftco-animate">
            <span style="color: var(--luxury-gold); font-weight: 700; text-transform: uppercase; letter-spacing: 2px;">Professional Medical Supplies</span>
            <h1 class="mt-3" style="color: #fff !important; font-weight: 800; font-size: 3.5rem;">Care for Your Loved Ones</h1>
            <p class="text-white-50 mt-3 mb-5">Quality mobility aids delivered across Trinidad & Tobago.</p>
            <a href="{{ route('shop.index') }}" class="btn btn-primary py-3 px-5">Shop Catalog</a>
        </div>
    </div>

    {{-- Features Section --}}
    <section class="py-5 bg-light text-center ftco-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4 ftco-animate">
                    <div class="feature-icon-box text-center p-3">
                        <span class="icon ion-ios-car" style="font-size: 50px; color: var(--luxury-teal);"></span>
                        <h3 class="font-weight-bold mt-3" style="color: var(--luxury-teal); font-size: 1.5rem;">Island-Wide Delivery</h3>
                        <p class="text-muted">Fast, discreet, and reliable delivery to your door anywhere in the country.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4 ftco-animate">
                    <div class="feature-icon-box text-center p-3">
                        <span class="icon ion-ios-medkit" style="font-size: 50px; color: var(--luxury-teal);"></span>
                        <h3 class="font-weight-bold mt-3" style="color: var(--luxury-teal); font-size: 1.5rem;">Hospital-Grade Quality</h3>
                        <p class="text-muted">We source only the highest standard of mobility and bedding equipment.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-4 ftco-animate">
                    <div class="feature-icon-box text-center p-3">
                        <span class="icon ion-ios-star" style="font-size: 50px; color: var(--luxury-teal);"></span>
                        <h3 class="font-weight-bold mt-3" style="color: var(--luxury-teal); font-size: 1.5rem;">Caregiver Rewards</h3>
                        <p class="text-muted">Earn points on every purchase to redeem on future care supplies.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
