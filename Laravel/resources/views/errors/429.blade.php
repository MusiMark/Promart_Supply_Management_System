@extends('layouts.error')

@section('title', '429 - Too many requests')
@section('code', '429')

@section('icon')
    <path d="M12 14a2 2 0 1 0 0-4 2 2 0 0 0 0 4z"/>
    <path d="M12 2a10 10 0 0 1 10 10"/>
    <path d="M12 6v6l3 3"/>
@endsection

@section('heading', 'Slow down a little')
@section('message')
    You've made too many requests in a short time.
    Please wait a moment before trying again.
@endsection

@section('actions')
    <button type="button" class="btn btn-primary" onclick="location.reload()">
        Try again
    </button>
    <a href="{{ url('/') }}" class="btn btn-link">Back to homepage</a>
@endsection

@section('help')
    Still blocked after a minute? <a href="#">Contact support</a>
@endsection