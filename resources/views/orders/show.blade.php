@extends('layouts.app')

@section('title', 'Order ' . $order->reference_no)

@section('content')
    <h1>Order {{ $order->reference_no }}</h1>

    <div class="status-box">
        <p>Status: <span class="status status-{{ strtolower($order->status) }}">{{ $order->status }}</span></p>
        <p>Name: <strong>{{ $order->student_name }}</strong></p>
        <p>Pickup time: <strong>{{ $order->pickup_time->format('M d, Y h:i A') }}</strong></p>
        <p>Placed on: {{ $order->created_at->format('M d, Y h:i A') }}</p>
    </div>

    <h2>Items</h2>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Item</th>
                    <th>Qty</th>
                    <th>Price</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $line)
                    <tr>
                        <td>{{ $line->menuItem->name }}</td>
                        <td>{{ $line->quantity }}</td>
                        <td>&#8369;{{ number_format($line->unit_price, 2) }}</td>
                        <td>&#8369;{{ number_format($line->subtotal, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3">Total</th>
                    <th>&#8369;{{ number_format($order->total, 2) }}</th>
                </tr>
            </tfoot>
        </table>
    </div>

    <p class="muted">Show this reference number at the stall when you pick up your order.</p>
    <p>
        <a href="{{ route('order') }}" class="btn">Place another order</a>
        <a href="{{ route('menu') }}" class="btn btn-outline">Back to menu</a>
    </p>
@endsection
