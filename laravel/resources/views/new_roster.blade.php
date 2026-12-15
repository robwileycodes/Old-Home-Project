@extends('template')

@section('content')

<h1>Current Roster</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<p>No roster has been created.</p>

<a href="{{ route('roster.create') }}">
    Create New Roster
</a>

@endsection