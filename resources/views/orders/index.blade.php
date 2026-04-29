@extends('components.mylayouts.layout-default')

@section('title', 'My Orders - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>My Orders</h1>
        <p>View your ElderEaseTT order history and payment status</p>
    </div>
</div>

<section class="ee-orders-section">
    <div class="container">

        @if($orders->count() > 0)

            <div class="ee-orders-card">
                <div class="ee-orders-card-header">
                    <div>
                        <h2>Order History</h2>
                        <p>Recent orders linked to your account.</p>
                    </div>

                    <a href="{{ route('shop.index') }}" class="btn btn-primary">
                        Continue Shopping
                    </a>
                </div>

                <div class="ee-orders-list">
                    @foreach($orders as $order)
                        <div class="ee-order-row">

                            <div class="ee-order-main">
                                <span class="ee-order-number">Order #{{ $order->Order_ID }}</span>

                                <h3>
                                    TT${{ number_format($order->Total_Amount, 2) }}
                                </h3>

                                <p>
                                    Placed on
                                    {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d M Y') : 'N/A' }}
                                </p>
                            </div>

                            <div class="ee-order-info">
                                <span>Payment</span>

                                <strong class="{{ $order->Payment_Status === 'Paid' ? 'text-success' : 'text-warning' }}">
                                    {{ $order->Payment_Status }}
                                </strong>
                            </div>

                            <div class="ee-order-info">
                                <span>Status</span>
                                <strong>{{ $order->Order_Status }}</strong>
                            </div>

                            <div class="ee-order-info">
                                <span>Points</span>
                                <strong class="ee-order-points">
                                    +{{ $order->Total_Points_Earned }}
                                </strong>
                            </div>

                            <div class="ee-order-action">
                                <a href="{{ route('orders.show', $order->Order_ID) }}" class="ee-view-order-btn">
                                    View Details
                                </a>
                            </div>

                        </div>
                    @endforeach
                </div>
            </div>

            <div class="ee-pagination-wrap mt-4">
                {{ $orders->links() }}
            </div>

        @else

            <div class="ee-empty-orders">
                <div class="ee-empty-orders-icon">📦</div>
                <h2>No orders yet</h2>
                <p>
                    Your completed Stripe orders will appear here after checkout.
                </p>

                <a href="{{ route('shop.index') }}" class="btn btn-primary px-5 py-3">
                    Start Shopping
                </a>
            </div>

        @endif

    </div>
</section>

@endsection
