{{-- 503.blade.php --}}
@extends('layouts.error')
@section('title', '503 - Maintenance')
@section('code', '503')
@section('icon')
    <circle cx="12" cy="12" r="9"/>
    <path d="M12 7v5l3 2"/>
@endsection
@section('heading', "We're briefly down for maintenance")
@section('message')
    ProMart is temporarily unavailable while we make a few improvements.
    Please check back shortly—we'll be back up and running soon.
@endsection
@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()">Try again</button>
    <a href="{{ url('/') }}" class="btn btn-link">Back to homepage</a>
@endsection
@section('help')
    Need an update on your order? <a href="#">Contact support</a>
@endsection