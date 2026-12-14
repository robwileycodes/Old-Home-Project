@extends('template')

@section('content')
<h1 class="patients-heading">Patients</h1>

<div class="patients-card">
    <form method="GET" action="{{ route('patients.index') }}" class="patients-search-form">
        <div class="patients-search-field">
            <label for="search-id">ID</label>
            <input id="search-id" type="text" name="id" value="{{ $filters['id'] }}" placeholder="Search ID">
        </div>

        <div class="patients-search-field">
            <label for="search-name">Name</label>
            <input id="search-name" type="text" name="name" value="{{ $filters['name'] }}" placeholder="Search Name">
        </div>

        <div class="patients-search-field">
            <label for="search-age">Age</label>
            <input id="search-age" type="number" name="age" value="{{ $filters['age'] }}" placeholder="Search Age">
        </div>

        <div class="patients-search-field">
            <label for="search-emergency-contact">Emergency Contact</label>
            <input id="search-emergency-contact" type="text" name="emergency_contact" value="{{ $filters['emergency_contact'] }}" placeholder="Search Contact">
        </div>

        <div class="patients-search-field">
            <label for="search-emergency-name">Emergency Contact Name</label>
            <input id="search-emergency-name" type="text" name="emergency_contact_name" value="{{ $filters['emergency_contact_name'] }}" placeholder="Search Name / Rel.">
        </div>

        <div class="patients-search-field">
            <label for="search-admission-date">Admission Date</label>
            <input id="search-admission-date" type="text" name="admission_date" value="{{ $filters['admission_date'] }}" placeholder="YYYY-MM-DD">
        </div>

        <div class="patients-search-actions">
            <button type="submit">Search</button>
            <a href="{{ route('patients.index') }}" class="patients-reset-link">Reset</a>
        </div>
    </form>

    <div class="patients-table-wrap">
        <table class="patients-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Age</th>
                    <th>Emergency Contact</th>
                    <th>Emergency Contact Name</th>
                    <th>Admission Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($patients as $patient)
                    <tr>
                        <td>{{ $patient->id }}</td>
                        <td>{{ $patient->name }}</td>
                        <td>{{ $patient->age ?? '—' }}</td>
                        <td>{{ $patient->emergency_contact }}</td>
                        <td>{{ $patient->emergency_contact_name }}</td>
                        <td>{{ $patient->admission_date }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="patients-empty">No matching patients found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection