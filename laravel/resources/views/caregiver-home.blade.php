@extends('template')

@section('content')

<h1 class="caregiver-home-heading">Caregiver Home</h1>



<form class="register-form">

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
    <select name="patient_id">

        <option value="">Select Patient</option>

        @foreach ($patients as $patient)
            <option value="{{ $patient->id }}">
                {{ $patient->first_name }} {{ $patient->last_name }}
            </option>
        @endforeach

    </select>
</td>
                <td><input type="checkbox"></td>
                <td><input type="checkbox"></td>
                <td><input type="checkbox"></td>
                <td><input type="checkbox"></td>
                <td><input type="checkbox"></td>
                <td><input type="checkbox"></td>
            </tr>
        </tbody>

    </table>

    <div class="caregiver-home-actions">
        <button type="submit">OK</button>
        <button type="reset">Cancel</button>
    </div>

</form>

@endsection