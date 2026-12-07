@extends('layouts.app')

@section('title', 'Admin: Menu Items')

@section('content')
    @include('admin._nav')

    <div class="page-head">
        <h1>Menu items</h1>
        <a href="{{ route('admin.menu-items.create') }}" class="btn">Add menu item</a>
    </div>

    @if ($menuItems->isEmpty())
        <p class="muted">No menu items yet.</p>
    @else
        <div class="table-wrap">
            <table class="table">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menuItems as $item)
                        <tr>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td>&#8369;{{ number_format($item->price, 2) }}</td>
                            <td>
                                @if ($item->is_available)
                                    <span class="status status-ready">Available</span>
                                @else
                                    <span class="status status-cancelled">Not available</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.menu-items.edit', $item) }}" class="btn btn-small btn-outline">Edit</a>

                                    <form method="POST" action="{{ route('admin.menu-items.destroy', $item) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this menu item?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-small btn-danger">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
