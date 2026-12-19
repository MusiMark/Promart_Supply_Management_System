{{-- 404.blade.php --}}
@extends('layouts.error')
@section('title', '404 - Page not found')
@section('code', '404')
@section('icon')
    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
    <path d="M3.27 6.96 12 12.01l8.73-5.05"/>
    <path d="M12 22.08V12"/>
@endsection
@section('heading', 'Page not found')
@section('message')
    The page you're looking for doesn't exist or has been moved.
    Check the address, or head back to the store.
@endsection
@section('actions')
    <a href="{{ url('/') }}" class="btn btn-primary">Back to homepage</a>
@endsection
@section('help')
    Need help? <a href="#">Contact support</a>
@endsection