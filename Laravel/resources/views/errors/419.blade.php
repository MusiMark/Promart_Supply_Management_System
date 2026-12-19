@extends('layouts.error')

@section('title', '419 - Page expired')
@section('code', '419')

@section('icon')
    <path d="M6 2h12M6 22h12"/>
    <path d="M8 2v4a4 4 0 0 0 8 0V2"/>
    <path d="M8 22v-4a4 4 0 0 1 8 0v4"/>
@endsection

@section('heading', 'Your session has expired')
@section('message')
    You were inactive for a while, or the page stayed open too long.
    Refresh the page and try again—your cart is still saved.
@endsection

@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()">
        Refresh page
    </button>
    <a href="{{ url('/') }}" class="btn btn-link">Back to homepage</a>
@endsection

@section('help')
    Trying to check out? <a href="{{ route('login') }}">Sign in again</a>
@endsection