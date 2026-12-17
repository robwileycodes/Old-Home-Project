@extends('template')

@section('content')
<h1>Doctor Dashboard</h1>

<div class="card">
    <a href="{{ route('doctor-patients.index') }}">
        View Patients
    </a>
</div>

<div class="card">
    <a href="{{ route('prescriptions.index') }}">
        Manage Prescriptions
    </a>
</div>

<div class="card">
    <a href="{{ route('appointments.index') }}">
        View Appointments
    </a>
</div>
@endsection