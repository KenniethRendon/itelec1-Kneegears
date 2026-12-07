@extends('layouts.app')

@section('title', 'Menu')

@section('content')
    <h1>Menu</h1>
    <p><a href="{{ route('order') }}" class="btn">Order now</a></p>

    <form method="GET" action="{{ route('menu') }}" class="filter-form">
        <div class="field">
            <label for="q">Search</label>
            <input type="text" id="q" name="q" value="{{ $search }}" placeholder="e.g. adobo">
        </div>

        <div class="field">
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="">All categories</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected($categoryId === $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="filter-actions">
            <button type="submit" class="btn">Filter</button>
            <a href="{{ route('menu') }}" class="btn btn-outline">Reset</a>
        </div>
    </form>

    @if ($items->isEmpty())
        <p class="muted">No menu items match your search.</p>
    @else
        <p class="muted">Showing {{ $items->count() }} {{ $items->count() === 1 ? 'item' : 'items' }}</p>

        <div class="grid">
            @foreach ($items as $item)
                <article class="card">
                    <span class="badge">{{ $item->category->name }}</span>
                    <h3>{{ $item->name }}</h3>
                    <p class="muted">{{ $item->description }}</p>
                    <p class="price">&#8369;{{ number_format($item->price, 2) }}</p>
                    @unless ($item->is_available)
                        <span class="badge badge-off">Sold out</span>
                    @endunless
                </article>
            @endforeach
        </div>
    @endif
@endsection
