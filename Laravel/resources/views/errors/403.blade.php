{{-- 403.blade.php --}}
@extends('layouts.error')
@section('title', '403 - Access denied')
@section('code', '403')
@section('icon')
    <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
@endsection
@section('heading', 'Access denied')
@section('message')
    You don't have permission to view this page.
    Sign in with the correct account, or return to the homepage.
@endsection
@section('actions')
    <a href="{{ route('login') }}" class="btn btn-primary">Sign in</a>
    <a href="{{ url('/') }}" class="btn btn-link">Back to homepage</a>
@endsection
@section('help')
    Think this is a mistake? <a href="#">Contact support</a>
@endsection