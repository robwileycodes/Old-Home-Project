@extends('template')

@section('content')

<h1 class="family-home-heading">Patient Home</h1>

<form method="GET" action="{{ route('patient.home') }}" class="register-form">

    <div class="form-row">

        <div class="form-field">
            <label for="patient_id">Patient ID</label>
            <input id="patient_id" type="text" value="{{ $patient['patient_id'] }}" readonly>
        </div>

        <div class="form-field">
            <label for="patient_name">Patient Name</label>
            <input id="patient_name" type="text" value="{{ $patient['patient_name'] }}" readonly>
        </div>

        <div class="form-field">
            <label for="patient_date">Date</label>
            <input id="patient_date" type="date" name="date" value="{{ $patient['date'] }}" onchange="this.form.submit()">
        </div>

    </div>

</form>

<table class="family-home-table">

    <thead>
        <tr>
            <th>Doctor's Name</th>
            <th>Doctor's Appointment</th>
            <th>Caregiver's Name</th>
            <th>Morning Medicine</th>
            <th>Afternoon Medicine</th>
            <th>Night Medicine</th>
            <th>Breakfast</th>
            <th>Lunch</th>
            <th>Dinner</th>
        </tr>
    </thead>

    <tbody>
        <tr>
            <td>{{ $patient['doctor_name'] }}</td>
            <td>{{ $patient['appointment'] }}</td>
            <td>{{ $patient['caregiver_name'] }}</td>
            <td>{{ $patient['morning_medicine'] }}</td>
            <td>{{ $patient['afternoon_medicine'] }}</td>
            <td>{{ $patient['night_medicine'] }}</td>
            <td>{{ $patient['breakfast'] }}</td>
            <td>{{ $patient['lunch'] }}</td>
            <td>{{ $patient['dinner'] }}</td>
        </tr>
    </tbody>

</table>

<p class="family-home-message">
    This page is accessed by the logged-in patient.
</p>

@endsection