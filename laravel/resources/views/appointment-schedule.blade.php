<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        padding: 30px;
    }

    h1 {
        color: #2c3e50;
    }

    form {
        background: white;
        padding: 20px;
        border-radius: 8px;
        max-width: 500px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    label {
        font-weight: bold;
    }

    input,
    select {
        width: 100%;
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 5px;
        box-sizing: border-box;
    }

    button {
        background-color: #007bff;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        cursor: pointer;
    }

    button:hover {
        background-color: #0056b3;
    }

    p {
        color: green;
        font-weight: bold;
    }
</style>


<h1>Appointment Scheduling</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('appointments.store') }}">
    @csrf

    <label>Patient</label>

    <select name="patient_id">

        @foreach($patients as $patient)

            <option value="{{ $patient->id }}">
                {{ $patient->first_name }}
                {{ $patient->last_name }}
            </option>

        @endforeach

    </select>


    <label>Doctor</label>

    <select name="doctor_name">

        @foreach($doctors as $doctor)

            <option value="{{ $doctor->first_name }} {{ $doctor->last_name }}">
                {{ $doctor->first_name }} {{ $doctor->last_name }}
            </option>

        @endforeach

    </select>

    <label>Date</label>

    <input type="date" name="appointment_date">

    <button type="submit">
        Schedule Appointment
    </button>

</form>

@extends('template')

@section('content')
    <h1 class="auth-heading">Doctor's Appointment</h1>

    @if (session('status'))
        <div class="auth-alert auth-alert-success">
            <p>{{ session('status') }}</p>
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

    <form method="POST" action="{{ route('appointments.store') }}" class="register-form">
        @csrf

        <div class="form-row">
            <div class="form-field">
                <label for="patient_id">Patient ID</label>
                <input id="patient_id" type="number" name="patient_id" value="{{ old('patient_id') }}" required>
            </div>

            <div class="form-field">
                <label for="patient_name">Patient Name</label>
                <input id="patient_name" type="text" name="patient_name" value="{{ old('patient_name') }}" readonly>
            </div>
        </div>

        <div class="form-row">
            <div class="form-field">
                <label for="appointment_date">Appointment Date</label>
                <input id="appointment_date" type="date" name="appointment_date" value="{{ old('appointment_date') }}" required>
            </div>

            <div class="form-field">
                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">Select Doctor</option>
                    @foreach ($doctors ?? [] as $doctor)
                        <option value="{{ $doctor->id }}" @selected(old('doctor_id') == $doctor->id)>
                            {{ $doctor->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Schedule Appointment</button>
            <a href="{{ route('roster.index') }}" class="cancel-link">Cancel</a>
        </div>
    </form>
@endsection

