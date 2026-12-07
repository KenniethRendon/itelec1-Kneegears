@extends('layouts.app')

@section('title', 'Admin: Order ' . $order->reference_no)

@section('content')
    @include('admin._nav')

    <h1>Order {{ $order->reference_no }}</h1>

    <div class="status-box">
        <p>Student: <strong>{{ $order->student_name }}</strong></p>
        <p>Pickup time: <strong>{{ $order->pickup_time->format('M d, Y h:i A') }}</strong></p>
        <p>Placed on: {{ $order->created_at->format('M d, Y h:i A') }}</p>
        <p>Current status: <span class="status status-{{ strtolower($order->status) }}">{{ $order->status }}</span></p>

        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="status-form">
            @csrf
            @method('PATCH')
            <select name="status" aria-label="Order status">
                @foreach (\App\Models\Order::STATUSES as $status)
                    <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-small">Update status</button>
        </form>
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

    <p><a href="{{ route('admin.orders.index') }}" class="btn btn-outline">Back to orders</a></p>
@endsection
