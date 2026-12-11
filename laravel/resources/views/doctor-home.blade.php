<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f6f9;
        padding: 30px;
    }

    h1 {
        color: #2c3e50;
    }

    .card {
        background: white;
        padding: 20px;
        margin-bottom: 15px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.1);
    }

    a {
        text-decoration: none;
        color: #007bff;
        font-weight: bold;
    }
</style>

<h1>Doctor Dashboard</h1>

<div class="card">
    <a href="{{ route('doctor-patients.index') }}">
        View Patients
    </a>
</div>

<div class="card">
    <a href="{{ route('prescriptions.index') }}">
        Manage Prescriptions
    </a>
</div>

<div class="card">
    <a href="{{ route('appointments.index') }}">
        View Appointments
    </a>
</div>