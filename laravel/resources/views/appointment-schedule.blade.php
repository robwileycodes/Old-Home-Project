@extends('template')

@section('content')

<h1 class="auth-heading">Doctor's Appointment</h1>

@if (session('status'))
    <div class="auth-alert auth-alert-success">
        <p>{{ session('status') }}</p>
    </div>
@endif

@if ($errors->any())
    <div class="auth-alert auth-alert-error">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST"
      action="{{ route('appointments.store') }}"
      class="register-form">

    @csrf

    <div class="form-row">

        <div class="form-field">
            <label for="patient_id">Patient ID</label>

            <input
                id="patient_id"
                type="number"
                name="patient_id"
                min="1"
                value="{{ old('patient_id') }}"
                required
            >
        </div>

        <div class="form-field">
            <label for="patient_name">Patient Name</label>

            <input
                id="patient_name"
                type="text"
                readonly
                placeholder="Enter Patient ID"
            >
        </div>

    </div>

    <div class="form-row">

        <div class="form-field">
            <label for="appointment_date">Appointment Date</label>

            <input
                id="appointment_date"
                type="date"
                name="appointment_date"
                value="{{ old('appointment_date') }}"
                required
            >
        </div>

        <div class="form-field">
            <label for="doctor_id">Doctor</label>

            <select id="doctor_id" name="doctor_id" required>
                <option value="">Select a date first</option>
            </select>
        </div>

    </div>

    <div class="form-actions">

        <button type="submit">
            Schedule Appointment
        </button>

        <a href="{{ route('roster.index') }}"
           class="cancel-link">
            Cancel
        </a>

    </div>

</form>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const patients = {{ Illuminate\Support\Js::from($patientsData) }};
    const doctors = {{ Illuminate\Support\Js::from($doctorsData) }};
    const rosters = {{ Illuminate\Support\Js::from($rostersData) }};

    const previousDoctorId = {{ Illuminate\Support\Js::from(old('doctor_id')) }};

    const patientIdInput = document.getElementById('patient_id');
    const patientNameInput = document.getElementById('patient_name');
    const appointmentDateInput = document.getElementById('appointment_date');
    const doctorSelect = document.getElementById('doctor_id');

    function updatePatientName() {

        const patient = patients.find(function (patient) {
            return String(patient.id) === patientIdInput.value;
        });

        if (patient) {
            patientNameInput.value = patient.name;
        } else {
            patientNameInput.value = '';
        }
    }

    function updateDoctors() {

        const selectedDate = appointmentDateInput.value;

        doctorSelect.innerHTML = '';

        const defaultOption = document.createElement('option');
        defaultOption.value = '';

        if (!selectedDate) {
            defaultOption.textContent = 'Select a date first';
            doctorSelect.appendChild(defaultOption);
            return;
        }

        const rosterDoctorIds = rosters
            .filter(function (roster) {
                return roster.date === selectedDate;
            })
            .map(function (roster) {
                return String(roster.doctor_id);
            });

        const availableDoctors = doctors.filter(function (doctor) {
            return rosterDoctorIds.includes(String(doctor.id));
        });

        if (availableDoctors.length === 0) {
            defaultOption.textContent = 'No doctors scheduled';
            doctorSelect.appendChild(defaultOption);
            return;
        }

        defaultOption.textContent = 'Select Doctor';
        doctorSelect.appendChild(defaultOption);

        availableDoctors.forEach(function (doctor) {

            const option = document.createElement('option');

            option.value = doctor.id;
            option.textContent = doctor.name;

            if (String(doctor.id) === String(previousDoctorId)) {
                option.selected = true;
            }

            doctorSelect.appendChild(option);
        });
    }

    patientIdInput.addEventListener('input', updatePatientName);

    appointmentDateInput.addEventListener('change', function () {
        updateDoctors();
    });

    updatePatientName();
    updateDoctors();

});
</script>

@endsection