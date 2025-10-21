@extends('Backend.master')
@section('title', 'POS Invoice - Order #' . $order->id)

@section('breadcrumb', 'POS Invoice')
@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">POS Invoice</h4>
                        <div>
                            <button onclick="window.print()" class="btn btn-light btn-sm">
                                <i class="fas fa-print"></i> Print
                            </button>
                            <a href="{{ route('orders.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to Orders
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body" id="invoice-content">
                    <!-- Restaurant Header -->
                    <div class="text-center mb-4">
                        <h2 class="mb-1">Restaurant Name</h2>
                        <p class="mb-0">123 Main Street, City, State 12345</p>
                        <p class="mb-0">Phone: (555) 123-4567 | Email: info@restaurant.com</p>
                    </div>

                    <hr>

                    <!-- Order Details -->
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <h5>Order Information</h5>
                            <p><strong>Order ID:</strong> #{{ $order->id }}</p>
                            <p><strong>Date:</strong> {{ $order->created_at->format('M d, Y') }}</p>
                            <p><strong>Time:</strong> {{ $order->created_at->format('H:i:s') }}</p>
                            <p><strong>Status:</strong>
                                @if($order->status == 'pending')
                                    <span class="badge bg-warning">Pending</span>
                                @elseif($order->status == 'processing')
                                    <span class="badge bg-info">Processing</span>
                                @elseif($order->status == 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary">{{ $order->status }}</span>
                                @endif
                            </p>
                        </div>
                        <div class="col-md-6">
                            <h5>Customer Information</h5>
                            <p><strong>Name:</strong> {{ $order->name }}</p>
                            <p><strong>Email:</strong> {{ $order->email }}</p>
                            <p><strong>Phone:</strong> {{ $order->phone }}</p>
                            <p><strong>Address:</strong> {{ $order->address }}, {{ $order->city }}, {{ $order->zipcode }}</p>
                            @if($order->special_instructions)
                                <p><strong>Special Instructions:</strong> {{ $order->special_instructions }}</p>
                            @endif
                        </div>
                    </div>

                    <hr>

                    <!-- Order Items -->
                    <h5>Order Items</h5>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Item</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($order->order_items as $item)
                                    <tr>
                                        <td>{{ $item['name'] }}</td>
                                        <td class="text-center">{{ $item['qty'] }}</td>
                                        <td class="text-end">${{ number_format($item['price'], 2) }}</td>
                                        <td class="text-end">${{ number_format($item['price'] * $item['qty'], 2) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <hr>

                    <!-- Order Totals -->
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Delivery & Payment</h5>
                            <p><strong>Delivery Date:</strong> {{ $order->delivery_date ? $order->delivery_date->format('M d, Y') : 'ASAP' }}</p>
                            <p><strong>Delivery Time:</strong> {{ $order->delivery_time ?: 'ASAP' }}</p>
                            <p><strong>Payment Method:</strong> {{ ucfirst($order->payment_method) }}</p>
                        </div>
                        <div class="col-md-6">
                            <div class="text-end">
                                <h5>Order Summary</h5>
                                <p><strong>Subtotal:</strong> ${{ number_format($order->subtotal, 2) }}</p>
                                <p><strong>Delivery Fee:</strong> ${{ number_format($order->delivery_fee, 2) }}</p>
                                <p><strong>Tax:</strong> ${{ number_format($order->tax, 2) }}</p>
                                <hr>
                                <h4><strong>Total: ${{ number_format($order->total, 2) }}</strong></h4>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <!-- Footer -->
                    <div class="text-center text-muted">
                        <p>Thank you for your order! Please keep this receipt for your records.</p>
                        <p>Printed on {{ now()->format('M d, Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Auto-print if accessed directly (optional)
    // Uncomment the line below if you want auto-print on load
    // window.print();
});
</script>

<style>
@media print {
    body * {
        visibility: hidden;
    }
    #invoice-content, #invoice-content * {
        visibility: visible;
    }
    #invoice-content {
        position: absolute;
        left: 0;
        top: 0;
        width: 100%;
    }
    .btn, .card-header .btn {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
}
</style>
@endsection
