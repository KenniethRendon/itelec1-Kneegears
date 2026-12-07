@extends('layouts.app')

@section('title', 'Admin: Add Menu Item')

@section('content')
    @include('admin._nav')

    <h1>Add menu item</h1>

    <form method="POST" action="{{ route('admin.menu-items.store') }}" novalidate>
        @csrf
        @include('admin.menu-items._form')
    </form>
@endsection
