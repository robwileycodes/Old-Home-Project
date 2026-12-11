@extends('template')

@section('content')

<h1>Patient Home</h1>

<div>

    <div>
        <label>Patient ID</label>
        <input type="text" value="Auto-filled after login" readonly>
    </div>

    <div>
        <label>Patient Name</label>
        <input type="text" value="Auto-filled after login" readonly>
    </div>

    <div>
        <label>Date</label>
        <input type="date" value="{{ date('Y-m-d') }}">
    </div>

</div>

<br>

<table border="1">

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

    <tr>
        <td>Not Assigned</td>
        <td>None</td>
        <td>Not Assigned</td>
        <td>None</td>
        <td>None</td>
        <td>None</td>
        <td>Not Recorded</td>
        <td>Not Recorded</td>
        <td>Not Recorded</td>
    </tr>

</table>

<p>This page is accessed by patient only.</p>

@endsection