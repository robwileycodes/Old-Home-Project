@extends('template')

@section('content')
    <h1 class="auth-heading">Employees</h1>

    @if (session('success'))
        <div class="auth-alert auth-alert-success">
            <p>{{ session('success') }}</p>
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

    <form method="GET" action="{{ route('employees.index') }}" class="register-form">
        <div class="form-row">
            <div class="form-field">
                <label for="search">Search Employees</label>
                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search by ID, name, role, or email"
                >
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Search</button>
            <a href="{{ route('employees.index') }}" class="cancel-link">Reset</a>
        </div>
    </form>

    <div class="approval-card">
        <div class="approval-table-wrap">
            <table class="approval-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Email</th>
                        <th>Phone</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->role }}</td>
                            <td>{{ $employee->email }}</td>
                            <td>{{ $employee->phone ?? 'N/A' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="approval-empty">No employees found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection