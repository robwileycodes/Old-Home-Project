@extends('template')

@section('content')
    <h1 class="welcome-heading">Welcome!</h1>
    <div class="welcome-functions">
        <a href="{{ route('register') }}" class="guest-only">Register</a>
        <a href="{{ route('login') }}" class="guest-only">Log in</a>
    </div>
@endsection