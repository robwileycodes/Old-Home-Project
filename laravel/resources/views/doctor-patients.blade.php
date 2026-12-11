<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        padding: 30px;
    }

    h1 {
        color: #2c3e50;
        margin-bottom: 20px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    th {
        background-color: #007bff;
        color: white;
    }

    th,
    td {
        padding: 12px;
        border: 1px solid #ddd;
        text-align: left;
    }

    tr:nth-child(even) {
        background-color: #f8f9fa;
    }

    tr:hover {
        background-color: #e9ecef;
    }
</style>

<h1>Doctor Patients</h1>

<table>

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
    </tr>

    @foreach($patients as $patient)

    <tr>

        <td>{{ $patient->id }}</td>

        <td>
            {{ $patient->first_name }}
            {{ $patient->last_name }}
        </td>

        <td>{{ $patient->email }}</td>

    </tr>

    @endforeach

</table>

<h2>Appointments</h2>

<table>

    <tr>
        <th>Patient ID</th>
        <th>Appointment Date</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($appointments as $appointment)

    <tr>

        <td>{{ $appointment->patient_id }}</td>

        <td>{{ $appointment->appointment_date }}</td>

        <td>{{ $appointment->status }}</td>

        <td>

            <a href="{{ route('prescriptions.index') }}">
                View Prescriptions
            </a>

        </td>

    </tr>

    @endforeach

</table>