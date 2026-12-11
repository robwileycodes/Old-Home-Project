<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        padding: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
        margin-bottom: 30px;
    }

    th, td {
        padding: 10px;
        border: 1px solid #ddd;
    }

    th {
        background: #007bff;
        color: white;
    }

    form {
        background: white;
        padding: 20px;
    }

    input,
    textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 10px;
    }

    button {
        background: #007bff;
        color: white;
        border: none;
        padding: 10px 15px;
    }
</style>

<h1>Prescriptions</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<h2>Previous Prescriptions</h2>

<table>
    <tr>
        <th>Patient</th>
        <th>Medication</th>
        <th>Dosage</th>
        <th>Frequency</th>
    </tr>

    @foreach($prescriptions as $prescription)

    <tr>
        <td>{{ $prescription->patient_id }}</td>
        <td>{{ $prescription->medication_name }}</td>
        <td>{{ $prescription->dosage }}</td>
        <td>{{ $prescription->frequency }}</td>
    </tr>

    @endforeach
</table>

@if($canCreate)

<h2>New Prescription</h2>

<form method="POST" action="{{ route('prescriptions.store') }}">
    @csrf

    <input type="number"
           name="patient_id"
           placeholder="Patient ID">

    <input type="text"
           name="appointment_link"
           placeholder="Appointment ID">

    <input type="text"
           name="medication_name"
           placeholder="Medication">

    <input type="text"
           name="dosage"
           placeholder="Dosage">

    <input type="text"
           name="frequency"
           placeholder="Frequency">

    <input type="number"
           name="duration_days"
           placeholder="Duration Days">

    <textarea name="doctor_notes"
              placeholder="Doctor Notes"></textarea>

    <button type="submit">
        Save Prescription
    </button>
</form>

@else

<p>
    Prescriptions can only be created on the appointment date.
</p>

@endif