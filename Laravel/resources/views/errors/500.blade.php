{{-- 500.blade.php --}}
@extends('layouts.error')
@section('title', '500 - Server error')
@section('code', '500')
@section('icon')
    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
    <path d="M12 9v4"/>
    <path d="M12 17h.01"/>
@endsection
@section('heading', 'Something went wrong on our end')
@section('message')
    Our server ran into an unexpected error while processing your request.
    Please try again in a moment—your cart and account are safe.
@endsection
@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()">Try again</button>
    <a href="{{ url('/') }}" class="btn btn-link">Back to homepage</a>
@endsection
@section('help')
    Still having trouble? <a href="#">Contact support</a>
@endsection