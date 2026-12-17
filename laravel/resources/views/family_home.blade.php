@extends('template')

@section('content')

<h1 class="register-heading">Family Member Home</h1>

@if ($errors->any())
    <div class="auth-alert auth-alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="GET" action="{{ route('family.home') }}" class="register-form">

    <div class="form-row">

        <div class="form-field">
            <label for="family_date">Date</label>
            <input type="date" id="family_date" name="date" value="{{ $filters['date'] ?? date('Y-m-d') }}" required>
        </div>

        <div class="form-field">
            <label for="family_code">Family Code</label>
            <input type="text" id="family_code" name="family_code" value="{{ $filters['family_code'] ?? '' }}" required>
        </div>

        <div class="form-field">
            <label for="patient_id">Patient ID</label>
            <input type="text" id="patient_id" name="patient_id" value="{{ $filters['patient_id'] ?? '' }}" required>
        </div>

    </div>

    <div class="form-actions">
        <button type="submit">OK</button>
        <a href="{{ route('family.home') }}" class="cancel-link">Cancel</a>
    </div>

</form>

<table class="patients-table">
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
            <td>{{ $patient['doctor_name'] ?: 'Not Assigned' }}</td>
            <td>{{ $patient['appointment'] ?: 'None' }}</td>
            <td>{{ $patient['caregiver_name'] ?: 'Not Assigned' }}</td>
            <td>{{ $patient['morning_medicine'] ?: 'None' }}</td>
            <td>{{ $patient['afternoon_medicine'] ?: 'None' }}</td>
            <td>{{ $patient['night_medicine'] ?: 'None' }}</td>
            <td>{{ $patient['breakfast'] ?: 'Not Recorded' }}</td>
            <td>{{ $patient['lunch'] ?: 'Not Recorded' }}</td>
            <td>{{ $patient['dinner'] ?: 'Not Recorded' }}</td>
        </tr>
    </tbody>
</table>

<p class="approval-empty">
    {{ $statusMessage }}
</p>

@endsection