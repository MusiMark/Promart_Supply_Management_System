@extends('layouts.error')

@section('title', '401 - Sign in required')
@section('code', '401')

@section('icon')
    <rect x="4" y="11" width="16" height="10" rx="2"/>
    <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
    <circle cx="12" cy="16" r="1.2"/>
@endsection

@section('heading', 'Please sign in to continue')
@section('message')
    This page is only available to signed-in customers.
    Sign in to your ProMart account to access your orders and cart.
@endsection

@section('actions')
    <a href="{{ route('login') }}" class="btn btn-primary">Sign in</a>
    <a href="{{ url('/') }}" class="btn btn-link">Back to homepage</a>
@endsection

@section('help')
    New to ProMart? <a href="{{ route('register') }}">Create an account</a>
@endsection