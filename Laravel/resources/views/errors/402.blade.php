@extends('layouts.error')

@section('title', '402 - Payment required')
@section('code', '402')

@section('icon')
    <rect x="2" y="5" width="20" height="14" rx="2"/>
    <path d="M2 10h20"/>
    <path d="M6 15h4"/>
@endsection

@section('heading', 'Payment required')
@section('message')
    This order or feature needs a completed payment before you can continue.
    Update your payment method or settle the outstanding balance to proceed.
@endsection

@section('actions')
    <a href="{{ route('profile.payments') }}" class="btn btn-primary">Update payment method</a>
    <a href="{{ url('/') }}" class="btn btn-link">Back to homepage</a>
@endsection

@section('help')
    Need help with a charge? <a href="#">Contact support</a>
@endsection