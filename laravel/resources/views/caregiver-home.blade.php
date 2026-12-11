@extends('template')

@section('content')
    <h1 class="auth-heading">Caregiver Home</h1>
    <p>Welcome, {{ auth()->user()->name ?? 'Caregiver' }}.</p>
@endsection