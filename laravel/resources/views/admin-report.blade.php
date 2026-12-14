@extends('template')

@section('content')

<h1>Missed Activities Report</h1>

@if($missedLogs->isEmpty())

    <p>No missed activities found.</p>

@else

    <table>

        <tr>
            <th>Patient ID</th>
            <th>Medicine</th>
            <th>Medicine Taken</th>
            <th>Meal</th>
            <th>Meal Completed</th>
        </tr>

        @foreach($missedLogs as $log)

        <tr>
            <td>{{ $log->patient_id }}</td>
            <td>{{ $log->medicine_name }}</td>
            <td>{{ $log->medicine_taken ? 'Yes' : 'No' }}</td>
            <td>{{ $log->meal_type }}</td>
            <td>{{ $log->meal_completed ? 'Yes' : 'No' }}</td>
        </tr>

        @endforeach

    </table>

@endif

@endsection