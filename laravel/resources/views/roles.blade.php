@extends('template')

@section('content')
    <h1 class="auth-heading">Roles</h1>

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

    <div class="approval-card">
        <div class="approval-table-wrap">
            <table class="approval-table">
                <thead>
                    <tr>
                        <th>Role</th>
                        <th>Access Level</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>{{ ucfirst($role->role) }}</td>
                            <td>{{ $role->access_level }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="approval-empty">No roles configured yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <form method="POST" action="{{ route('roles.store') }}" class="register-form">
        @csrf

        <div class="form-row">
            <div class="form-field">
                <label for="role">New Role</label>
                <input id="role" type="text" name="role" value="{{ old('role') }}" placeholder="e.g., admin, supervisor, doctor" required>
            </div>

            <div class="form-field">
                <label for="access_level">Access Level</label>
                <input id="access_level" type="number" min="1" max="10" name="access_level" value="{{ old('access_level') }}" placeholder="1 - 10" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit">Ok</button>
            <a href="{{ route('roles.index') }}" class="cancel-link">Cancel</a>
        </div>
    </form>
@endsection