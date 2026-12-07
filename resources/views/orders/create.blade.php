@extends('layouts.app')

@section('title', 'Place an Order')

@section('content')
    <h1>Place an order</h1>
    <p class="muted">Choose your items and pickup time. Pay and collect at the stall.</p>

    @if (session('last_reference'))
        <div class="alert alert-info">
            Your last order: <a href="{{ route('orders.show', session('last_reference')) }}">{{ session('last_reference') }}</a>
        </div>
    @endif

    <form method="POST" action="{{ route('order.store') }}" novalidate>
        @csrf

        <div class="contact-form">
            <div class="field">
                <label for="student_name">Your name</label>
                <input type="text" id="student_name" name="student_name"
                       value="{{ old('student_name', session('student_name')) }}"
                       class="@error('student_name') is-invalid @enderror">
                @error('student_name')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field">
                <label for="pickup_time">Pickup time</label>
                <input type="datetime-local" id="pickup_time" name="pickup_time"
                       value="{{ old('pickup_time') }}"
                       class="@error('pickup_time') is-invalid @enderror">
                @error('pickup_time')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <h2>Choose items</h2>

        @if ($errors->has('items') || $errors->has('items.*'))
            <div class="alert alert-error" role="alert">
                {{ $errors->first('items') ?: $errors->first('items.*') }}
            </div>
        @endif

        @forelse ($categories as $category)
            <h3 class="category-title">{{ $category->name }}</h3>

            <div class="order-list">
                @foreach ($category->menuItems as $item)
                    <div class="order-row">
                        <div class="order-info">
                            <strong>{{ $item->name }}</strong>
                            <span class="muted">{{ $item->description }}</span>
                            <span class="price">&#8369;{{ number_format($item->price, 2) }}</span>
                        </div>
                        <div class="order-qty">
                            <label for="item-{{ $item->id }}" class="sr-only">Quantity for {{ $item->name }}</label>
                            <input type="number" id="item-{{ $item->id }}" name="items[{{ $item->id }}]"
                                   min="0" max="20" value="{{ old('items.' . $item->id, 0) }}">
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <p class="muted">No menu items are available right now.</p>
        @endforelse

        <p><button type="submit" class="btn">Place order</button></p>
    </form>
@endsection
