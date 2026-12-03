<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DormGroupController;
use App\Http\Controllers\MeetingSundayController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::resource('meeting-sunday', MeetingSundayController::class);

// បញ្ជូនពីទំព័រដើម (Root URL) ទៅកាន់ទំព័រ Login របស់ Admin ដោយស្វ័យប្រវត្តិ
Route::get('/', function () {
    return redirect()->route('admin.login');
});


Route::prefix('admin')->name('admin.')->group(function () {
    // សម្រាប់ Admin ដែលមិនទាន់ Login (ការពារមិនឱ្យ Admin ដែល Login រួចចូលទំព័រនេះទៀត)
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');

        Route::get('/register', [AdminAuthController::class, 'showRegisterForm'])->name('register');
        Route::post('/register', [AdminAuthController::class, 'register'])->name('register.submit');
    });

    // សម្រាប់ Admin ដែលបាន Login រួច (Protected Routes)
    Route::middleware('auth:admin')->group(function () {
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
        // --- ROUTES សម្រាប់ PROFILE ---
        Route::get('/profile', [AdminAuthController::class, 'profile'])->name('profile');
        Route::post('/profile/update', [AdminAuthController::class, 'updateProfile'])->name('profile.update');

        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        // Dormitory Group Management (protected)
        Route::resource('dorm-groups', DormGroupController::class);

        // Student Registration Management (protected)
        Route::resource('students', StudentController::class);

    });
});
use App\Http\Controllers\NotificationController;

Route::post('/admin/notifications/mark-as-read', [NotificationController::class, 'markAsRead'])->name('admin.notifications.markAsRead');
use App\Http\Controllers\MeetingSundayAttendanceController;

Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    // បង្ហាញទំព័រ Meeting of Sunday
    Route::get('/meeting-sunday', [MeetingSundayAttendanceController::class, 'index'])->name('meeting-sunday.index');
    
    // Update តែវត្តមានសិស្ស
    Route::put('/meeting-sunday/{student}/attendance', [MeetingSundayAttendanceController::class, 'updateAttendance'])->name('meeting-sunday.update-attendance');
});
// Route សម្រាប់ Form Update វត្តមានសិស្ស (ចាំបាច់ត្រូវមាន)
Route::put('/meeting-sunday/students/{student}/attendance', [MeetingSundayController::class, 'updateStudentAttendance'])
    ->name('meeting-sunday.students.attendance');

// Route ដើមរបស់អ្នក
Route::resource('meeting-sunday', MeetingSundayController::class);

use App\Http\Controllers\EventController;

Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Route ផ្សេងៗរបស់ admin របស់អ្នក (ឧ. Dashboard, Students, Dorm Groups ជាដើម)

    // Route Resource សម្រាប់ Events (បង្កើត URLs ទាំងអស់ដូចជា /admin/events, /admin/events/{event}, ฯลฯ)
    Route::resource('events', EventController::class);
});
use App\Http\Controllers\MeetingMondayWednesdayController;

Route::middleware(['auth:admin'])->group(function () {
    // Meeting Monday to Wednesday Routes
    Route::get('/meeting-monday-wednesday', [MeetingMondayWednesdayController::class, 'index'])->name('meeting-mw.index');
    Route::post('/meeting-monday-wednesday', [MeetingMondayWednesdayController::class, 'store'])->name('meeting-mw.store');
    Route::put('/meeting-monday-wednesday/{id}', [MeetingMondayWednesdayController::class, 'update'])->name('meeting-mw.update');
    Route::delete('/meeting-monday-wednesday/{id}', [MeetingMondayWednesdayController::class, 'destroy'])->name('meeting-mw.destroy');
    Route::put('/meeting-monday-wednesday/students/{student}/attendance', [MeetingMondayWednesdayController::class, 'updateStudentAttendance'])->name('meeting-mw.attendance');
});
use App\Http\Controllers\MeetingSatSundayController;

Route::middleware(['auth:admin'])->group(function () {
    Route::resource('meeting-sat-sunday', MeetingSatSundayController::class)->parameters(['meeting-sat-sunday' => 'id']);
    Route::put('meeting-sat-sunday/students/{student}/attendance', [MeetingSatSundayController::class, 'updateStudentAttendance'])->name('meeting-sat-sunday.attendance');
});

// ១. Route បង្ហាញ Form Register
Route::get('/register-student', [StudentController::class, 'publicCreate'])->name('student.public.create');

// ២. Route សម្រាប់បញ្ជូនទិន្នន័យទៅរក្សាទុកក្នុង Database
Route::post('/register-student', [StudentController::class, 'publicStore'])->name('student.public.store');

// ៣. Route បង្ហាញទំព័រ Welcome និងព័ត៌មានសិស្សដែលទើបចុះឈ្មោះរួច
Route::get('/register-student/success/{student}', [StudentController::class, 'publicSuccess'])->name('student.public.success');
// ៤. Route បង្ហាញ Form កែប្រែព័ត៌មានចុះឈ្មោះ
Route::get('/register-student/{student}/edit', [StudentController::class, 'publicEdit'])->name('student.public.edit');

// ៥. Route រក្សាទុកទិន្នន័យដែលបានកែប្រែ
Route::put('/register-student/{student}', [StudentController::class, 'publicUpdate'])->name('student.public.update');
Route::post('/admin/students/import-excel', [StudentController::class, 'importExcel'])->name('admin.students.import-excel');
Route::post('/admin/students/import-photos', [StudentController::class, 'importPhotos'])->name('admin.students.import-photos');