@extends('template')

@section('content')

<h1 class="caregiver-home-heading">Caregiver Home</h1>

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

<form method="POST" action="{{ route('caregiver.home.store') }}" class="register-form">
    @csrf

    <div class="form-row">
        <div class="form-field">
            <label for="log_date">Log Date</label>
            <input
                id="log_date"
                type="date"
                name="log_date"
                value="{{ old('log_date', $today ?? date('Y-m-d')) }}"
                required
            >
        </div>
    </div>

    <table class="caregiver-home-table">

        <thead>
            <tr>
                <th>Name</th>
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
                <td>
                    <select name="patient_id" required>
                        <option value="">Select Patient</option>

                        @foreach ($patients as $patient)
                            <option value="{{ $patient->id }}" {{ (string) old('patient_id') === (string) $patient->id ? 'selected' : '' }}>
                                {{ $patient->first_name }} {{ $patient->last_name }}
                            </option>
                        @endforeach
                    </select>
                </td>
                <td><input type="checkbox" name="morning_medicine" value="1" {{ old('morning_medicine') ? 'checked' : '' }}></td>
                <td><input type="checkbox" name="afternoon_medicine" value="1" {{ old('afternoon_medicine') ? 'checked' : '' }}></td>
                <td><input type="checkbox" name="night_medicine" value="1" {{ old('night_medicine') ? 'checked' : '' }}></td>
                <td><input type="checkbox" name="breakfast" value="1" {{ old('breakfast') ? 'checked' : '' }}></td>
                <td><input type="checkbox" name="lunch" value="1" {{ old('lunch') ? 'checked' : '' }}></td>
                <td><input type="checkbox" name="dinner" value="1" {{ old('dinner') ? 'checked' : '' }}></td>
            </tr>
        </tbody>

    </table>

    <div class="caregiver-home-actions">
        <button type="submit">OK</button>
        <button type="reset">Cancel</button>
    </div>

</form>

@endsection