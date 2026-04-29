@extends('components.mylayouts.layout-default')

@section('title', 'Admin Order #' . $order->Order_ID . ' - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>Order #{{ $order->Order_ID }}</h1>
        <p>Admin view of order, items, delivery and status</p>
    </div>
</div>

<section class="ee-admin-section">
    <div class="container">

        <div class="row">

            <div class="col-lg-8 mb-4">
                <div class="ee-admin-card">
                    <h2>Order Items</h2>

                    <div class="table-responsive mt-4">
                        <table class="table ee-admin-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Total</th>
                                    <th>Points</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($items as $item)
                                    <tr>
                                        <td>{{ $item->Product_Name }}</td>
                                        <td>{{ $item->Quantity }}</td>
                                        <td>TT${{ number_format($item->Unit_Price, 2) }}</td>
                                        <td>TT${{ number_format($item->Line_Total, 2) }}</td>
                                        <td>+{{ $item->Points_Earned }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <a href="{{ route('admin.orders.index') }}" class="ee-back-cart-link">
                        Back to Orders
                    </a>
                </div>
            </div>

            <div class="col-lg-4 mb-4">
                <div class="ee-admin-card">
                    <h2>Order Summary</h2>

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
                        <strong>- TT${{ number_format($order->Discount_Amount ?? 0, 2) }}</strong>
                    </div>

                    <div class="ee-summary-total">
                        <span>Total Paid</span>
                        <strong>TT${{ number_format($order->Total_Amount, 2) }}</strong>
                    </div>

                    <hr>

                    <h4>Update Status</h4>

                    <form action="{{ route('admin.orders.updateStatus', $order->Order_ID) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <select name="Order_Status" class="form-control mb-3">
                            <option value="Processing" {{ $order->Order_Status == 'Processing' ? 'selected' : '' }}>Processing</option>
                            <option value="Packed" {{ $order->Order_Status == 'Packed' ? 'selected' : '' }}>Packed</option>
                            <option value="Out for Delivery" {{ $order->Order_Status == 'Out for Delivery' ? 'selected' : '' }}>Out for Delivery</option>
                            <option value="Completed" {{ $order->Order_Status == 'Completed' ? 'selected' : '' }}>Completed</option>
                            <option value="Cancelled" {{ $order->Order_Status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>

                        <button type="submit" class="btn btn-primary btn-block">
                            Update Status
                        </button>
                    </form>
                </div>

                <div class="ee-admin-card mt-4">
                    <h2>Delivery Details</h2>

                    <p><strong>Name:</strong> {{ $order->Full_Name }}</p>
                    <p><strong>Address:</strong> {{ $order->Delivery_Address }}</p>
                    <p><strong>City:</strong> {{ $order->City }}</p>
                    <p><strong>Phone:</strong> {{ $order->Phone }}</p>
                </div>
            </div>

        </div>

    </div>
</section>

@endsection
