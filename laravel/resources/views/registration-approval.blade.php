@extends('template')

@section('content')
    <h1 class="approval-heading">Pending Registrations</h1>

    @if (session('status'))
        <div class="auth-alert auth-alert-success">
            <p>{{ session('status') }}</p>
        </div>
    @endif

    <div class="approval-card">
        @if ($pendingUsers->isEmpty())
            <p class="approval-empty">No pending registrations.</p>
        @else
            <div class="approval-table-wrap">
                <table class="approval-table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendingUsers as $pendingUser)
                            <tr>
                                <td>{{ $pendingUser->name }}</td>
                                <td>{{ $pendingUser->email }}</td>
                                <td>{{ $pendingUser->role }}</td>
                                <td>{{ $pendingUser->phone }}</td>
                                <td>
                                    <div class="approval-actions">
                                        <form method="POST" action="{{ route('registration-approval.approve', $pendingUser) }}">
                                            @csrf
                                            <button type="submit" class="btn-approve">Approve</button>
                                        </form>

                                        <form method="POST" action="{{ route('registration-approval.reject', $pendingUser) }}">
                                            @csrf
                                            <button type="submit" class="btn-reject">Reject</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection