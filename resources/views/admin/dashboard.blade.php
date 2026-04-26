@extends('components.mylayouts.layout-default')

@section('content')
{{-- Hero Section to match the rest of the site --}}
<div class="hero-wrap hero-bread" style="background: var(--luxury-teal); padding: 4em 0;">
    <div class="container text-center">
        <h1 style="color: var(--luxury-gold) !important; font-weight: 800;">Admin Control Center</h1>
        <p style="color: #fff; font-weight: 600; text-transform: uppercase;">System Management & Oversight</p>
    </div>
</div>

<div class="container" style="margin-top: -30px; margin-bottom: 80px;">
    <div class="row justify-content-center">
        <div class="col-md-10 ftco-animate">
            <div class="card shadow-lg border-0" style="border-radius: 15px; overflow: hidden;">
                <div class="card-header text-white p-4" style="background: #222;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Welcome, Administrator {{ Auth::user()->Firstname }}</h4>
                        <span class="badge badge-warning p-2" style="background: var(--luxury-gold); color: #000;">System Secure</span>
                    </div>
                </div>

                <div class="card-body p-5">
                    {{-- Quick Stats Row --}}
                    <div class="row mb-5 text-center">
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="text-muted small text-uppercase">Total Inventory</h6>
                                <h2 style="color: var(--luxury-teal); font-weight: 800;">248</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="text-muted small text-uppercase">Active Caregivers</h6>
                                <h2 style="color: var(--luxury-teal); font-weight: 800;">1,102</h2>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <h6 class="text-muted small text-uppercase">Loyalty Points Issued</h6>
                                <h2 style="color: var(--luxury-gold); font-weight: 800;">15.4k</h2>
                            </div>
                        </div>
                    </div>

                    <div class="text-center">
                        <p class="lead text-muted">Select a management module to proceed:</p>
                        <hr class="my-4" style="width: 50px; border-top: 3px solid var(--luxury-gold); margin: 0 auto;">

                        <div class="d-flex justify-content-center gap-3 mt-5">
                            <a href="{{ route('admin.products.index') }}" class="btn btn-primary py-3 px-5 mx-2" style="font-size: 1.1rem; min-width: 250px;">
                                📦 Manage Medical Supplies
                            </a>
                            <a href="{{ route('admin.ledger') }}" class="btn btn-primary py-3 px-5 mx-2" style="background-color: #222 !important; border-color: #222 !important; font-size: 1.1rem; min-width: 250px;">
                                📝 View Loyalty Ledger
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
