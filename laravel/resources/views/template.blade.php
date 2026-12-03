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
                        <li>
                            <p>Admin Links</p>
                            <ul>
                                <li><a href="{{ route('registration-approval.index') }}" class="role-admin">Registration Approval</a></li>
                                <li><a href="#" class="role-admin">Additional Patient Info</a></li>
                                <li><a href="#" class="role-admin">Doctor's Appointment</a></li>
                                <li><a href="#" class="role-admin">New Roster</a></li>
                                <li><a href="#" class="role-admin">Patients</a></li>
                                <li><a href="{{ route('employees.index') }}" class="role-admin">Employees</a></li>
                                <li><a href="#" class="role-admin">Admin Report</a></li>
                                <li><a href="#" class="role-admin">Roles</a></li>
                                <li><a href="#" class="role-admin">Payment</a></li>
                            </ul>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'supervisor')
                        <li>
                            <p>Supervisor Links</p>
                            <ul>
                                <li><a href="#" class="role-supervisor">Additional Patient Info</a></li>
                                <li><a href="#" class="role-supervisor">Doctor's Appointment</a></li>
                                <li><a href="#" class="role-supervisor">New Roster</a></li>
                                <li><a href="#" class="role-supervisor">Patients</a></li>
                                <li><a href="{{ route('employees.index') }}" class="role-supervisor">Employees</a></li>
                                <li><a href="#" class="role-supervisor">Admin Report</a></li>
                            </ul>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'doctor')
                        <li>
                            <p>Doctor Links</p>
                            <ul>
                                <li><a href="{{ route('doctor.home') }}" class="role-doctor">Doctor's Home</a></li>
                                <li><a href="#" class="role-doctor">Patients</a></li>
                            </ul>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'caregiver')
                        <li>
                            <p>Caregiver Links</p>
                            <ul>
                                <li><a href="{{ route('caregiver.home') }}" class="role-Caregiver">Caregiver's Home</a></li>
                                <li><a href="#" class="role-Caregiver">Patients</a></li>
                            </ul>
                        </li>
                    @endif

                    @if (auth()->user()->role === 'patient')
                        <div class="patient-link">
                            <li><a href="{{ route('patient.home') }}" class="role-patient">Patient's Home</a></li>
                        </div>
                    @endif

                    @if (auth()->user()->role === 'family')
                        <div class="family-link">
                            <li><a href="{{ route('family.home') }}" class="role-family">Family Member's Home</a></li>
                        </div>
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
        <p>© Copyright 2026. All Rights Reserved.</p>
    </footer>
</body>
</html>