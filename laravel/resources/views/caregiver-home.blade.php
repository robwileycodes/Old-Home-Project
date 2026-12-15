@extends('template')

@section('content')

<h1>Caregiver Home</h1>

<p>This page is accessed by the caregiver who logged in.</p>

<form>

<table border="1">

    <tr>
        <th>Name</th>
        <th>Morning Medicine</th>
        <th>Afternoon Medicine</th>
        <th>Night Medicine</th>
        <th>Breakfast</th>
        <th>Lunch</th>
        <th>Dinner</th>
    </tr>

    <tr>
        <td>Patient Name</td>
        <td><input type="checkbox"></td>
        <td><input type="checkbox"></td>
        <td><input type="checkbox"></td>
        <td><input type="checkbox"></td>
        <td><input type="checkbox"></td>
        <td><input type="checkbox"></td>
    </tr>

</table>

<br>

<button type="submit">OK</button>
<button type="reset">Cancel</button>

</form>

@endsection