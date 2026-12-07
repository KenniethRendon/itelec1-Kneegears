@extends('layouts.app')

@section('title', 'Track Order')

@section('content')
    <h1>Track your order</h1>
    <p class="muted">Enter the reference number you received when you placed your order.</p>

    <form method="POST" action="{{ route('track.find') }}" class="contact-form" novalidate>
        @csrf

        <div class="field">
            <label for="reference">Reference number</label>
            <input type="text" id="reference" name="reference"
                   value="{{ old('reference', session('last_reference')) }}"
                   placeholder="e.g. ORD-AB12CD"
                   class="@error('reference') is-invalid @enderror">
            @error('reference')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn">Find order</button>
    </form>
@endsection
