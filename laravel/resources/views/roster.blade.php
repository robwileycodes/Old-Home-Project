@extends('template')

@section('content')

<h1 class="register-heading">Roster</h1>

@if (session('success'))
    <div class="auth-alert auth-alert-success">
        <p>{{ session('success') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="auth-alert auth-alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@if (auth()->user()->role === 'admin' || auth()->user()->role === 'supervisor')

    <h2 class="register-heading">Create Daily Roster</h2>

    <form method="POST" action="{{ route('roster.store') }}" class="register-form">
        @csrf

        <div class="form-row">
            <div class="form-field">
                <label for="roster_date">Date</label>
                <input
                    type="date"
                    id="roster_date"
                    name="roster_date"
                    value="{{ old('roster_date') }}"
                    required
                >
            </div>

            <div class="form-field">
                <label for="doctor">Doctor ID</label>
                <input
                    type="number"
                    id="doctor"
                    name="doctor"
                    value="{{ old('doctor') }}"
                    required
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Create Roster</button>
        </div>
    </form>

@else

    <div class="approval-card">

        <h2>Current Roster</h2>

        <p>
            Roster information will be displayed here when available.
        </p>

    </div>

@endif

@endsection