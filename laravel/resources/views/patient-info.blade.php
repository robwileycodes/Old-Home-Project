@extends('template')

@section('content')
    <h1 class="auth-heading">Additional Information of Patient</h1>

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

    <form method="POST" action="{{ route('patient-info.store') }}" class="register-form">
        @csrf

        <div class="form-row">
            <div class="form-field">
                <label for="patient_id">Patient ID</label>
                <input id="patient_id" type="number" name="patient_id" value="{{ old('patient_id') }}" required>
            </div>

            <div class="form-field">
                <label for="patient_name">Patient Name</label>
                <input
                    id="patient_name"
                    type="text"
                    name="patient_name"
                    value="{{ old('patient_name') }}"
                    readonly
                    placeholder="Populates when ID is entered"
                >
            </div>
        </div>

        <div class="form-row">
            <div class="form-field">
                <label for="group">Group</label>
                <input id="group" type="text" name="group" value="{{ old('group') }}" required>
            </div>

            <div class="form-field">
                <label for="admission_date">Admission Date</label>
                <input id="admission_date" type="date" name="admission_date" value="{{ old('admission_date') }}" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Ok</button>
            <a href="{{ route('roster.index') }}" class="cancel-link">Cancel</a>
        </div>
    </form>

    <script>
        const patientIdInput = document.getElementById('patient_id');
        const patientNameInput = document.getElementById('patient_name');
        const groupInput = document.getElementById('group');
        const admissionDateInput = document.getElementById('admission_date');

        async function fetchPatientInfo() {
            const id = patientIdInput.value.trim();

            if (!id) {
                patientNameInput.value = '';
                return;
            }

            try {
                const response = await fetch(`/patient-info/lookup/${encodeURIComponent(id)}`, {
                    headers: { 'Accept': 'application/json' }
                });

                if (!response.ok) {
                    patientNameInput.value = '';
                    return;
                }

                const data = await response.json();

                if (data.found) {
                    patientNameInput.value = data.name;
                    if (data.group && !groupInput.value) {
                        groupInput.value = data.group;
                    }
                    if (data.admission_date && !admissionDateInput.value) {
                        admissionDateInput.value = data.admission_date;
                    }
                } else {
                    patientNameInput.value = '';
                }
            } catch (e) {
                patientNameInput.value = '';
            }
        }

        patientIdInput.addEventListener('input', fetchPatientInfo);
        if (patientIdInput.value) {
            fetchPatientInfo();
        }
    </script>
@endsection