
<h1>Employee List</h1>
@if(session('success'))
    <p>{{ session('success') }}</p>
@endif
<form method="GET" action="{{ route('employees.index') }}">
    <input
        type="text"
        name="search"
        placeholder="Search employees..."
        value="{{ request('search') }}"
    >

    <button type="submit">Search</button>
</form>

<table>
    <tr>
        <th>ID</th>
        <th>Employee ID</th>
        <th>Role</th>
        <th>Salary</th>
    </tr>

    @foreach($employees as $employee)
    <tr>
        <td>{{ $employee->id }}</td>
        <td>{{ $employee->employee_id }}</td>
        <td>{{ $employee->role }}</td>
        <td>
            <form method="POST"
                action="{{ route('employees.salary.update', $employee->id) }}">

                @csrf

                <input
                    type="number"
                    name="salary"
                    value="{{ $employee->salary }}"
                    min="0"
                >

                <button type="submit">
                    Update
                </button>

            </form>
        </td>
    </tr>
    @endforeach
</table>

