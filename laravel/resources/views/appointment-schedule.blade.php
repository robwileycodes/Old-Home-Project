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

