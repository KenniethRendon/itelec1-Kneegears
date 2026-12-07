@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <section class="hero">
        <h1>Skip the line. Order ahead.</h1>
        <p>
            Short break between classes? Browse the food stall's menu in the UCLM canteen,
            place your order online, and pick it up when it is ready.
        </p>
        <a href="{{ route('menu') }}" class="btn">View the menu</a>
        <a href="{{ route('order') }}" class="btn btn-outline">Order now</a>
    </section>

    <section>
        <h2>Today's picks</h2>

        @if ($featured->isEmpty())
            <p class="muted">No menu items yet. Please check back soon.</p>
        @else
            <div class="grid">
                @foreach ($featured as $item)
                    <article class="card">
                        <span class="badge">{{ $item->category->name }}</span>
                        <h3>{{ $item->name }}</h3>
                        <p class="muted">{{ $item->description }}</p>
                        <p class="price">&#8369;{{ number_format($item->price, 2) }}</p>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    <section>
        <h2>How it works</h2>
        <ol class="steps">
            <li>Browse the menu and choose what you want.</li>
            <li>Place your pre-order and pick a pickup time.</li>
            <li>Collect your food at the stall between classes.</li>
        </ol>
    </section>
@endsection
