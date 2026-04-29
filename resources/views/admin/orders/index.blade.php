@extends('components.mylayouts.layout-default')

@section('title', 'Admin Orders - ElderEaseTT')

@section('content')

<div class="ee-page-header">
    <div class="container text-center">
        <h1>Admin Orders</h1>
        <p>View customer purchases and payment status</p>
    </div>
</div>

<section class="ee-admin-section">
    <div class="container">

        <div class="ee-admin-card">
            <div class="ee-admin-card-header">
                <div>
                    <h2>Customer Orders</h2>
                    <p>Orders completed through Stripe checkout will appear here.</p>
                </div>

                <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
                    Dashboard
                </a>
            </div>

            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table ee-admin-table">
                        <thead>
                            <tr>
                                <th>Order</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Payment</th>
                                <th>Status</th>
                                <th>Points</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($orders as $order)
                                <tr>
                                    <td>
                                        <strong>#{{ $order->Order_ID }}</strong>
                                        <small>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</small>
                                    </td>

                                    <td>
                                        <strong>{{ $order->Full_Name }}</strong>
                                        <small>{{ $order->City }}</small>
                                    </td>

                                    <td>TT${{ number_format($order->Total_Amount, 2) }}</td>

                                    <td>
                                        <span class="ee-admin-badge success">
                                            {{ $order->Payment_Status }}
                                        </span>
                                    </td>

                                    <td>{{ $order->Order_Status }}</td>

                                    <td class="text-warning font-weight-bold">
                                        +{{ $order->Total_Points_Earned }}
                                    </td>

                                    <td class="text-right">
                                        <a href="{{ route('admin.orders.show', $order->Order_ID) }}"
                                           class="ee-admin-small-btn">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="ee-pagination-wrap">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <h4 class="text-muted">No orders found yet.</h4>
                </div>
            @endif
        </div>

    </div>
</section>

@endsection
