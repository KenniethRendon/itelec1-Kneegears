@extends('layouts.app')

@section('title', 'Admin: Edit Menu Item')

@section('content')
    @include('admin._nav')

    <h1>Edit menu item</h1>

    <form method="POST" action="{{ route('admin.menu-items.update', $menuItem) }}" novalidate>
        @csrf
        @method('PUT')
        @include('admin.menu-items._form')
    </form>
@endsection
