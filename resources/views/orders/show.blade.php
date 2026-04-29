@extends('components.mylayouts.layout-default')

@section('title', 'Order #' . $order->Order_ID . ' - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>Order #{{ $order->Order_ID }}</h1>
        <p>Review your order details, items, payment and delivery information</p>
    </div>
</div>

<section class="ee-orders-section">
    <div class="container">

        <div class="row">

            <div class="col-lg-8 mb-4">
                <div class="ee-orders-card">

                    <div class="ee-orders-card-header">
                        <div>
                            <h2>Order Items</h2>
                            <p>
                                Placed on
                                {{ $order->created_at ? \Carbon\Carbon::parse($order->created_at)->format('d M Y, h:i A') : 'N/A' }}
                            </p>
                        </div>

                        <a href="{{ route('orders.index') }}" class="ee-view-order-btn">
                            Back to Orders
                        </a>
                    </div>

                    <div class="ee-order-items-list">
                        @foreach($items as $item)
                            <div class="ee-order-item-row">

                                <div>
                                    <h3>{{ $item->Product_Name }}</h3>
                                    <p>
                                        Quantity: {{ $item->Quantity }}
                                        · Unit Price: TT${{ number_format($item->Unit_Price, 2) }}
                                    </p>
                                    <span>
                                        Points Earned: +{{ $item->Points_Earned }}
                                    </span>
                                </div>

                                <strong>
                                    TT${{ number_format($item->Line_Total, 2) }}
                                </strong>

                            </div>
                        @endforeach
                    </div>

                </div>
            </div>

            <div class="col-lg-4">
                <div class="ee-order-summary-card">

                    <h2>Summary</h2>

                    <div class="ee-summary-line">
                        <span>Subtotal</span>
                        <strong>TT${{ number_format($order->Subtotal, 2) }}</strong>
                    </div>

                    <div class="ee-summary-line">
                        <span>Tier</span>
                        <strong>{{ $order->Tier_Name ?? 'N/A' }}</strong>
                    </div>

                    <div class="ee-summary-line ee-discount-line">
                        <span>Discount</span>
                        <strong>
                            - TT${{ number_format($order->Discount_Amount ?? 0, 2) }}
                        </strong>
                    </div>

                    <div class="ee-summary-line">
                        <span>Delivery</span>
                        <strong>
                            {{ $order->Delivery_Fee > 0 ? 'TT$' . number_format($order->Delivery_Fee, 2) : 'FREE' }}
                        </strong>
                    </div>

                    <div class="ee-summary-line ee-summary-points">
                        <span>Points Earned</span>
                        <strong>+{{ $order->Total_Points_Earned }}</strong>
                    </div>

                    <hr>

                    <div class="ee-summary-total">
                        <span>Total Paid</span>
                        <strong>TT${{ number_format($order->Total_Amount, 2) }}</strong>
                    </div>

                    <hr>

                    <div class="ee-order-meta">
                        <p>
                            <span>Payment Method</span>
                            <strong>{{ $order->Payment_Method }}</strong>
                        </p>

                        <p>
                            <span>Payment Status</span>
                            <strong>{{ $order->Payment_Status }}</strong>
                        </p>

                        <p>
                            <span>Order Status</span>
                            <strong>{{ $order->Order_Status }}</strong>
                        </p>
                    </div>

                </div>

                <div class="ee-order-summary-card mt-4">
                    <h2>Delivery Details</h2>

                    <div class="ee-order-meta">
                        <p>
                            <span>Name</span>
                            <strong>{{ $order->Full_Name }}</strong>
                        </p>

                        <p>
                            <span>Address</span>
                            <strong>{{ $order->Delivery_Address }}</strong>
                        </p>

                        <p>
                            <span>City</span>
                            <strong>{{ $order->City }}</strong>
                        </p>

                        <p>
                            <span>Phone</span>
                            <strong>{{ $order->Phone }}</strong>
                        </p>
                    </div>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
