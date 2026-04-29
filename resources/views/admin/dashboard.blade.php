@extends('components.mylayouts.layout-default')

@section('title', 'Admin Dashboard - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>Admin Control Center</h1>
        <p>System Management & Oversight</p>
    </div>
</div>

<section class="ee-admin-section">
    <div class="container">

        <div class="ee-admin-welcome">
            <div>
                <h2>Welcome, Administrator {{ Auth::user()->Firstname ?? 'Admin' }}</h2>
                <p>Manage ElderEaseTT inventory, customer orders, and loyalty activity.</p>
            </div>

            <span>System Secure</span>
        </div>

        <div class="row mb-4 text-center">

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="ee-admin-stat-card">
                    <span>📦</span>
                    <p>Total Inventory</p>
                    <h3>{{ number_format($totalProducts ?? 0) }}</h3>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="ee-admin-stat-card">
                    <span>👥</span>
                    <p>Active Caregivers</p>
                    <h3>{{ number_format($totalUsers ?? 0) }}</h3>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="ee-admin-stat-card">
                    <span>⭐</span>
                    <p>Loyalty Points Issued</p>
                    <h3>{{ number_format($totalPoints ?? 0) }}</h3>
                </div>
            </div>

            <div class="col-lg-3 col-md-6 mb-4">
                <div class="ee-admin-stat-card">
                    <span>🧾</span>
                    <p>Total Orders</p>
                    <h3>{{ number_format($totalOrders ?? 0) }}</h3>
                </div>
            </div>

        </div>

        <div class="row">

            <div class="col-lg-8 mb-4">
                <div class="ee-admin-card">
                    <h3>Select a Management Module</h3>
                    <p>Choose an area of the system to manage.</p>

                    <div class="ee-admin-module-grid">

                        <a href="{{ route('admin.products.index') }}" class="ee-admin-module">
                            <span>📦</span>
                            <h4>Manage Medical Supplies</h4>
                            <p>Add, edit, delete, and update product inventory.</p>
                        </a>

                        <a href="{{ route('admin.orders.index') }}" class="ee-admin-module">
                            <span>🧾</span>
                            <h4>Manage Orders</h4>
                            <p>View customer purchases and update order statuses.</p>
                        </a>

                        <a href="{{ route('admin.ledger') }}" class="ee-admin-module">
                            <span>📝</span>
                            <h4>View Loyalty Ledger</h4>
                            <p>Monitor loyalty points earned by users.</p>
                        </a>

                        <a href="{{ route('shop.index') }}" class="ee-admin-module">
                            <span>🛍️</span>
                            <h4>View Storefront</h4>
                            <p>Preview the customer-facing shop page.</p>
                        </a>

                    </div>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="ee-admin-card">
                    <h3>Recent Orders</h3>
                    <p>Latest customer orders.</p>

                    @if(isset($recentOrders) && $recentOrders->count() > 0)
                        @foreach($recentOrders as $order)
                            <div class="ee-admin-recent-order">
                                <div>
                                    <strong>Order #{{ $order->Order_ID }}</strong>
                                    <p>{{ $order->Full_Name }}</p>
                                </div>

                                <span>TT${{ number_format($order->Total_Amount, 2) }}</span>
                            </div>
                        @endforeach
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">No recent orders yet.</p>
                        </div>
                    @endif
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
