@extends('layouts.app')

{{-- We hide the default banner from the layout so we can use our custom Hero section below --}}
@section('hideBanner', true)

@section('content')
<style>
    /* Home Page Specific Overrides */
    .hero-medical {
        background: linear-gradient(135deg, var(--luxury-teal) 0%, #00261f 100%);
        padding: 8em 0 6em;
        position: relative;
        overflow: hidden;
    }

    .hero-medical::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background: url('{{ asset('template_default/images/bg_6.jpg') }}') center center/cover;
        opacity: 0.1; /* Very subtle background image texture */
        z-index: 1;
    }

    .hero-content {
        position: relative;
        z-index: 2;
    }

    .hero-title {
        color: #ffffff;
        font-weight: 800;
        font-size: 3.5rem;
        line-height: 1.2;
        margin-bottom: 1rem;
    }

    .hero-subtitle {
        color: var(--luxury-gold);
        text-transform: uppercase;
        letter-spacing: 3px;
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
        display: block;
    }

    .feature-box {
        background: #ffffff;
        padding: 2.5rem 2rem;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        height: 100%;
        transition: transform 0.3s ease, border-bottom 0.3s ease;
        border-bottom: 4px solid transparent;
    }

    .feature-box:hover {
        transform: translateY(-10px);
        border-bottom: 4px solid var(--luxury-gold);
    }

    .feature-icon {
        width: 70px;
        height: 70px;
        background: rgba(0, 77, 64, 0.05);
        color: var(--luxury-teal);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-bottom: 1.5rem;
    }

    .promo-section {
        background-color: #F8FDFB;
        border-top: 1px solid #E0EAE7;
        border-bottom: 1px solid #E0EAE7;
    }
</style>

{{-- 1. HERO SECTION --}}
<section class="hero-medical">
    <div class="container hero-content">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-10 ftco-animate">
                <span class="hero-subtitle">ElderEaseTT • Quality Medical Supplies</span>
                <h1 class="hero-title">Premium Care for Your Loved Ones.</h1>
                <p class="lead text-white-50 mb-4" style="font-size: 1.1rem; max-width: 500px;">
                    Equip your home with hospital-grade medical supplies, mobility aids, and monitoring tools. Delivered safely across Trinidad & Tobago.
                </p>
                <div class="mt-4">
                    <a href="{{ route('shop.index') }}" class="btn btn-primary py-3 px-5 mr-2 shadow" style="font-size: 1.1rem;">Shop Catalog</a>
                    <a href="#rewards" class="btn btn-outline-light py-3 px-4" style="font-size: 1.1rem;">Learn About Rewards</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. CORE FEATURES SECTION --}}
<section class="ftco-section bg-light pt-5 pb-5">
    <div class="container">
        <div class="row mt-n5">
            {{-- Feature 1 --}}
            <div class="col-md-4 mb-4 ftco-animate">
                <div class="feature-box text-center">
                    <div class="feature-icon mx-auto">
                        <span class="flaticon-shipped"></span>
                    </div>
                    <h3 class="h5 font-weight-bold" style="color: var(--luxury-teal);">Island-Wide Delivery</h3>
                    <p class="text-muted mb-0">Fast, reliable delivery from Port of Spain to San Fernando. Your supplies arrive safely to your door.</p>
                </div>
            </div>
            {{-- Feature 2 --}}
            <div class="col-md-4 mb-4 ftco-animate">
                <div class="feature-box text-center">
                    <div class="feature-icon mx-auto">
                        <span class="flaticon-quality"></span>
                    </div>
                    <h3 class="h5 font-weight-bold" style="color: var(--luxury-teal);">Hospital-Grade Quality</h3>
                    <p class="text-muted mb-0">We source only the best. From orthopedic mattresses to titanium wheelchairs, quality is guaranteed.</p>
                </div>
            </div>
            {{-- Feature 3 --}}
            <div class="col-md-4 mb-4 ftco-animate">
                <div class="feature-box text-center">
                    <div class="feature-icon mx-auto">
                        <span class="ion-ios-heart"></span>
                    </div>
                    <h3 class="h5 font-weight-bold" style="color: var(--luxury-teal);">Caregiver Rewards</h3>
                    <p class="text-muted mb-0">Earn loyalty points on every single purchase. Redeem them for discounts on future medical supplies.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. LOYALTY SYSTEM PROMO (Highlights your A-Grade Feature) --}}
<section id="rewards" class="ftco-section promo-section">
    <div class="container">
        <div class="row justify-content-center mb-5 pb-3">
            <div class="col-md-7 heading-section ftco-animate text-center">
                <span class="subheading" style="color: var(--luxury-gold);">The ElderEaseTT Advantage</span>
                <h2 class="mb-4">Earn Points While You Care</h2>
                <p>Caring for an elderly family member is a long-term commitment. Our built-in loyalty system gives back to caregivers by awarding points on every item in our catalog.</p>
            </div>
        </div>
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card border-0 shadow-sm rounded-lg overflow-hidden">
                    <div class="card-body p-5 text-center">
                        <div class="display-4 mb-3" style="color: var(--luxury-gold);">
                            <i class="ion-ios-star"></i>
                        </div>
                        <h3 class="font-weight-bold" style="color: var(--luxury-teal);">10 Points for Every $100 Spent</h3>
                        <p class="lead text-muted mb-4">Create an account today to start building your points balance automatically at checkout.</p>
                        <a href="{{ route('register') }}" class="btn btn-primary py-3 px-5">Create Free Account</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. STATS SECTION --}}
<section class="ftco-section ftco-counter" id="section-counter" style="padding: 4em 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="row">
                    <div class="col-md-4 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="100" style="color: var(--luxury-teal);">0</strong>
                                <span>% Quality Guarantee</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="24" style="color: var(--luxury-teal);">0</strong>
                                <span>Hour Local Support</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 d-flex justify-content-center counter-wrap ftco-animate">
                        <div class="block-18 text-center">
                            <div class="text">
                                <strong class="number" data-number="500" style="color: var(--luxury-teal);">0</strong>
                                <span>+ Items In Catalog</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
