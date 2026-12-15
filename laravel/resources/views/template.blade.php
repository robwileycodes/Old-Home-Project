<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Template</title>
</head>
<body>
    <header>
        <div class="header-links">
            @guest
                <div class="logged-out-links">
                    <ul>
                        <li><a href="{{ route('login') }}" class="guest-only">Log in</a></li>
                        <li><a href="{{ route('register') }}" class="guest-only">Register</a></li>
                    </ul>
                </div>
            @endguest

            @auth
                <div class="logged-in-link">
                    <form method="POST" action="{{ route('logout') }}" class="logout-form">
                        @csrf
                        <button type="submit" class="auth-only logout-btn">Log out</button>
                    </form>
                </div>
            @endauth
        </div>
        <img src="{{ asset('header-logo.png') }}" alt="header-logo">
        <nav>
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                @auth
                    <li><a href="{{ route('roster.index') }}">Roster</a></li>

                    @if (auth()->user()->role === 'admin')
                                <li><a href="{{ route('registration-approval.index') }}" class="role-admin">Registration Approval</a></li>
                                <li><a href="{{ route('appointments.index') }}" class="role-admin">Doctor's Appointment</a></li>
                                <li><a href="#" class="role-admin">New Roster</a></li>
                                <li><a href="{{ route('patients.index') }}" class="role-admin">Patients</a></li>
                                <li><a href="{{ route('patient-info.index') }}" class="role-admin">Additional Patient Info</a></li>
                                <li><a href="{{ route('employees.index') }}" class="role-admin">Employees</a></li>
                                <li><a href="{{ route('admin-report.index') }}" class="role-admin">Admin Report</a></li>
                                <li><a href="{{ route('roles.index') }}" class="role-admin">Roles</a></li>
                                <li><a href="{{ route('payments.index') }}" class="role-admin">Payment</a></li>
                    @endif

                    @if (auth()->user()->role === 'supervisor')
                                <li><a href="{{ route('patient-info.index') }}" class="role-supervisor">Additional Patient Info</a></li>
                                <li><a href="{{ route('appointments.index') }}" class="role-supervisor">Doctor's Appointment</a></li>
                                <li><a href="#" class="role-supervisor">New Roster</a></li>
                                <li><a href="{{ route('patients.index') }}" class="role-supervisor">Patients</a></li>
                                <li><a href="{{ route('employees.index') }}" class="role-supervisor">Employees</a></li>
                                <li><a href="{{ route('admin-report.index') }}" class="role-supervisor">Admin Report</a></li>
                    @endif

                    @if (auth()->user()->role === 'doctor')
                                <li><a href="{{ route('doctor.home') }}" class="role-doctor">Doctor's Home</a></li>
                                <li><a href="{{ route('patients.index') }}" class="role-doctor">Patients</a></li>
                    @endif

                    @if (auth()->user()->role === 'caregiver')
                                <li><a href="{{ route('caregiver.home') }}" class="role-caregiver">Caregiver's Home</a></li>
                                <li><a href="{{ route('patients.index') }}" class="role-caregiver">Patients</a></li>
                    @endif

                    @if (auth()->user()->role === 'patient')
                        <li class="patient-link"><a href="{{ route('patient.home') }}" class="role-patient">Patient's Home</a></li>
                    @endif

                    @if (auth()->user()->role === 'family')
                        <li class="family-link"><a href="{{ route('family.home') }}" class="role-family">Family Member's Home</a></li>
                    @endif
                @endauth
            </ul>
        </nav>
    </header>
    <main>
        @yield('content')
    </main>
    <aside></aside>
    <footer>
        <h2>Old Home Management System</h2>
        <h3>© Copyright 2026. All Rights Reserved.</h3>
    </footer>
</body>
</html>