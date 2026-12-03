@extends('template')

@section('content')
    <h1>Pending Registrations</h1>

    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if ($pendingUsers->isEmpty())
        <p>No pending registrations.</p>
    @else
        <table>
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
                            <form method="POST" action="{{ route('registration-approval.approve', $pendingUser) }}" style="display:inline;">
                                @csrf
                                <button type="submit">Approve</button>
                            </form>

                            <form method="POST" action="{{ route('registration-approval.reject', $pendingUser) }}" style="display:inline;">
                                @csrf
                                <button type="submit">Reject</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection