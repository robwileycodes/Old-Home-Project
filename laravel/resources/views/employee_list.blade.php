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
                    placeholder="Search by name, role, or ID"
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
                        <th>Salary</th>
                        @if (auth()->user()?->role === 'admin')
                            <th>Update Salary</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($employees as $employee)
                        <tr>
                            <td>{{ $employee->id }}</td>
                            <td>{{ $employee->name }}</td>
                            <td>{{ $employee->role }}</td>
                            <td>${{ number_format((float) $employee->salary, 2) }}</td>
                            @if (auth()->user()?->role === 'admin')
                                <td>
                                    <form method="POST" action="{{ route('employees.salary.update', $employee->id) }}" class="approval-actions">
                                        @csrf
                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            name="salary"
                                            value="{{ old('salary', $employee->salary) }}"
                                            required
                                        >
                                        <button type="submit" class="btn-approve">Save</button>
                                    </form>
                                </td>
                            @endif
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