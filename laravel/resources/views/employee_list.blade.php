
<h1>Employee List</h1>

<form method="GET" action="{{ route('employees.index') }}">
    <input
        type="text"
        name="search"
        placeholder="Search employees..."
        value="{{ request('search') }}"
    >

    <button type="submit">Search</button>
</form>

<table border="1">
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
        <td>{{ $employee->salary }}</td>
    </tr>
    @endforeach
</table>

