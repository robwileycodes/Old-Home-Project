@extends('template')

@section('content')

<h1>Family Member Home</h1>

<form>

    <div>
        <label for="family_date">Date</label>
        <input type="date" id="family_date" value="{{ date('Y-m-d') }}">
    </div>

    <div>
        <label for="family_code">Family Code</label>
        <input type="text" id="family_code" name="family_code">
    </div>

    <div>
        <label for="patient_id">Patient ID</label>
        <input type="text" id="patient_id" name="patient_id">
    </div>

    <div>
        <button type="submit">OK</button>
        <button type="reset">Cancel</button>
    </div>

</form>

<br>

<table border="1">

    <tr>
        <th>Doctor's Name</th>
        <th>Doctor's Appointment</th>
        <th>Caregiver's Name</th>
        <th>Morning Medicine</th>
       