@extends('layouts.app')

@section('title', 'Admin: Orders')

@section('content')
    @include('admin._nav')

    <h1>Orders</h1>

    @if ($orders->isEmpty())
        <p class="muted">No orders yet.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Reference</th>
                        <th>Student</th>
                        <th>Pickup</th>
                        <th>Items</th>
                        <th>Total</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->reference_no }}</a></td>
                            <td>{{ $order->student_name }}</td>
                            <td>{{ $order->pickup_time->format('M d, h:i A') }}</td>
                            <td>{{ $order->items_count }}</td>
                            <td>&#8369;{{ number_format($order->total, 2) }}</td>
                            <td>
                                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="status-form">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" aria-label="Status for {{ $order->reference_no }}">
                                        @foreach (\App\Models\Order::STATUSES as $status)
                                            <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-small">Update</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
