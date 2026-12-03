@extends('template')

@section('content')

<h1>Registration Approval</h1>

@if ($errors->any())
    <div>
        <p>{{ $errors->first() }}</p>
    </div>
@endif

<div class="approval-form">

    <h2>Pending User Accounts</h2>

    <p>Review and approve pending registrations.</p>

    <div class="pending-users">

        <p>No pending users found.</p>

        {{-- Future Implementation --}}
        {{--
        @foreach ($users as $user)
            <div>
                <p>{{ $user->first_name }} {{ $user->last_name }}</p>
                <p>{{ $user->email }}</p>
                <p>{{ $user->role }}</p>

                <button>Approve</button>
                <button>Reject</button>
            </div>
        @endforeach
        --}}

    </div>

    <div>
        <a href="{{ route('home') }}">Back</a>
    </div>

</div>

@endsection