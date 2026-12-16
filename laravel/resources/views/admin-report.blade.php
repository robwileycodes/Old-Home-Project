@extends('template')

@section('content')

<h1 class="report-heading">Missed Activities Report</h1>

<div class="report-card">

    @if($missedLogs->isEmpty())

        <p class="report-empty">No missed activities found.</p>

    @else

        <div class="report-table-wrap">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Patient ID</th>
                        <th>Medicine</th>
                        <th>Medicine Taken</th>
                        <th>Meal</th>
                        <th>Meal Completed</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($missedLogs as $log)
                    <tr>
                        <td>{{ $log->patient_id }}</td>
                        <td>{{ $log->medicine_name }}</td>
                        <td>{{ $log->medicine_taken ? 'Yes' : 'No' }}</td>
                        <td>{{ $log->meal_type }}</td>
                        <td>{{ $log->meal_completed ? 'Yes' : 'No' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @endif

</div>

@endsection