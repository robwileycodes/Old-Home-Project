@extends('template')

@section('content')
    <h1 class="auth-heading">Login</h1>

    @if (session('status'))
        <div class="auth-alert auth-alert-success">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    @if ($errors->any())
        <div class="auth-alert auth-alert-error">
            <p>{{ $errors->first() }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login.submit') }}" class="auth-form login-form">
        @csrf

        <div class="form-section">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <div class="form-section">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required>
        </div>

        <div class="form-actions">
            <button type="submit">Ok</button>
            <a href="{{ route('home') }}" class="cancel-link">Cancel</a>
        </div>
    </form>
@endsection