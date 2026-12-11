@extends('template')

@section('content')

<h1>Family Member Home</h1>

<form>

    <div>
        <label>Date</label>
        <input type="date" value="{{ date('Y-m-d') }}">
    </div>

    <div>
        <label>Family Code</label>
        <input type="text" name="family_code">
    </div>

    <div>
        <label>Patient ID</label>
        <input type="text" name="patient_id">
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

<p>
    Family members must enter a valid Family Code and Patient ID
    to view patient information.
</p>

@endsection