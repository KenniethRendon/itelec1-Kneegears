@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
    <h1>Contact us</h1>
    <p class="muted">Questions, feedback or suggestions? Send us a message.</p>

    <form method="POST" action="{{ route('contact.store') }}" class="contact-form" novalidate>
        @csrf

        <div class="field">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   class="@error('name') is-invalid @enderror">
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   class="@error('email') is-invalid @enderror">
            @error('email')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5"
                      class="@error('message') is-invalid @enderror">{{ old('message') }}</textarea>
            @error('message')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn">Send message</button>
    </form>
@endsection
