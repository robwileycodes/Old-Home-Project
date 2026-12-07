<h1>Appointment Scheduling</h1>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<form method="POST" action="{{ route('appointments.store') }}">
    @csrf

    <label>Patient ID</label>
    <input type="text" name="patient_id">

    <br><br>

    <label>Doctor</label>

    <select name="doctor_name">

        @foreach($doctors as $doctor)

            <option value="{{ $doctor->first_name }} {{ $doctor->last_name }}">
                {{ $doctor->first_name }} {{ $doctor->last_name }}
            </option>

        @endforeach

    </select>

    <br><br>

    <label>Date</label>

    <input type="date" name="appointment_date">

    <br><br>

    <button type="submit">
        Schedule Appointment
    </button>

</form>
