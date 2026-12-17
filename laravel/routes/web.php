<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RegistrationApprovalController;
use App\Http\Controllers\PatientInfoController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\RosterController;
use App\Http\Controllers\DoctorPatientController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PatientHomeController;
use App\Http\Controllers\FamilyHomeController;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\PatientListController;
use App\Http\Controllers\CaregiverHomeController;
use App\Http\Controllers\PaymentController;


Route::get('/', function () {
    return view('index');
})->name('home');

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/roster', [RosterController::class, 'index'])
        ->name('roster.index');

        Route::get('/roster/new', [RosterController::class, 'create'])
    ->name('roster.create');

    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name('employees.index');

    Route::post('/employees/{id}/salary',
        [EmployeeController::class, 'updateSalary'])
        ->name('employees.salary.update');

    Route::get('/appointments', [AppointmentController::class, 'index'])
        ->name('appointments.index');

    Route::post('/appointments', [AppointmentController::class, 'store'])
        ->name('appointments.store');

    // Registration approval routes
    Route::get('/registration-approval', [RegistrationApprovalController::class, 'index'])
        ->name('registration-approval.index');

    Route::post('/registration-approval/{user}/approve', [RegistrationApprovalController::class, 'approve'])
        ->name('registration-approval.approve');

    Route::post('/registration-approval/{user}/reject', [RegistrationApprovalController::class, 'reject'])
        ->name('registration-approval.reject');

    Route::get('/doctor-patients', [DoctorPatientController::class, 'index'])
        ->name('doctor-patients.index');

    Route::get('/prescriptions', [PrescriptionController::class, 'index'])
        ->name('prescriptions.index');

    Route::post('/prescriptions', [PrescriptionController::class, 'store'])
        ->name('prescriptions.store');

    Route::post('/roster', [RosterController::class, 'store'])
        ->name('roster.store');

        
    // Payment routes
    Route::get('/payments', [PaymentController::class, 'index'])
        ->name('payments.index');

    Route::post('/payments', [PaymentController::class, 'store'])
        ->name('payments.store');

    Route::post('/payments/update-charges', [PaymentController::class, 'updateCharges'])
        ->name('payments.update-charges');

    Route::post('/payments/{payment}/pay', [PaymentController::class, 'pay'])
        ->name('payments.pay');


    // additional patient info routes
    Route::get('/patient-info', [PatientInfoController::class, 'index'])->name('patient-info.index');
    Route::get('/patient-info/lookup/{id}', [PatientInfoController::class, 'lookup'])->name('patient-info.lookup');
    Route::post('/patient-info', [PatientInfoController::class, 'store'])->name('patient-info.store');

    // Admin report route
    Route::get('/admin-report', [AdminReportController::class, 'index'])
        ->name('admin-report.index');

    // patient list viewr
    Route::get('/patients', [PatientListController::class, 'index'])->name('patients.index');

    // roles page routes
    Route::get('/roles', [RoleController::class, 'index'])
    ->name('roles.index');

    Route::post('/roles', [RoleController::class, 'store'])
        ->name('roles.store');

    Route::get('/caregiver/home', [CaregiverHomeController::class, 'index'])
        ->name('caregiver.home');

    Route::post('/caregiver/home', [CaregiverHomeController::class, 'store'])
        ->name('caregiver.home.store');

    // Temporary role home pages
    Route::get('/doctor/home', function () {
        return view('doctor-home');
    })->name('doctor.home');

    Route::get('/caregiver/home', [CaregiverHomeController::class, 'index'])
    ->name('caregiver.home');

    Route::get('/patient/home', [PatientHomeController::class, 'index'])
    ->name('patient.home');

    Route::get('/family/home', [FamilyHomeController::class, 'index'])
    ->name('family.home');
});