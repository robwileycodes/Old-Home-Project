 <?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RegistrationApprovalController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/roster', function () {
        return 'Roster placeholder';
    })->name('roster.index');

    Route::get('/employees', [EmployeeController::class, 'index'])
        ->name('employees.index');

<<<<<<< HEAD
    Route::get('/registration-approval', [RegistrationApprovalController::class, 'index']);
=======
    // Registration approval routes
    Route::get('/registration-approval', [RegistrationApprovalController::class, 'index'])
        ->name('registration-approval.index');
    Route::post('/registration-approval/{user}/approve', [RegistrationApprovalController::class, 'approve'])
        ->name('registration-approval.approve');
    Route::post('/registration-approval/{user}/reject', [RegistrationApprovalController::class, 'reject'])
        ->name('registration-approval.reject');

    // Role home placeholders so login redirects don't 404
    Route::get('/doctor/home', fn () => 'Doctor Home placeholder')->name('doctor.home');
    Route::get('/caregiver/home', fn () => 'Caregiver Home placeholder')->name('caregiver.home');
    Route::get('/patient/home', fn () => 'Patient Home placeholder')->name('patient.home');
    Route::get('/family/home', fn () => 'Family Home placeholder')->name('family.home');
});
>>>>>>> 65d698ddc1d36d1e292e71e3eb2a88ac685396f0
