@extends('template')

@section('content')

<h1>Create Daily Roster</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('roster.store') }}">
    @csrf

    <div>
        <label for="roster_date">Date</label>
        <input type="date"
               id="roster_date"
               name="roster_date"
               required>
    </div>

    <div>
        <label for="patient_group">Patient Group</label>
        <input type="text"
               id="patient_group"
               name="patient_group">
    </div>

    <div>
        <label for="supervisor">Supervisor</label>
        <input type="text"
               id="supervisor"
               name="supervisor">
    </div>

    <div>
        <label for="doctor">Doctor ID</label>
        <input type="number"
               id="doctor"
               name="doctor"
               required>
    </div>

    <div>
        <label for="caregiver1">Caregiver 1</label>
        <input type="text"
               id="caregiver1"
               name="caregiver1">
    </div>

    <div>
        <label for="caregiver2">Caregiver 2</label>
        <input type="text"
               id="caregiver2"
               name="caregiver2">
    </div>

    <div>
        <label for="caregiver3">Caregiver 3</label>
        <input type="text"
               id="caregiver3"
               name="caregiver3">
    </div>

    <div>
        <label for="caregiver4">Caregiver 4</label>
        <input type="text"
               id="caregiver4"
               name="caregiver4">
    </div>

    <button type="submit">
        Create Roster
    </button>
</form>

@endsection