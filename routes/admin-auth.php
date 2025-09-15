    <?php

    use App\Http\Controllers\Admin\Auth\LoginController;
    use App\Http\Controllers\Admin\Auth\RegisteredUserController;
    use App\Http\Controllers\Admin\StudentController;
    use App\Http\Controllers\Admin\AdminProfileController;
    use App\Http\Controllers\Admin\EnrollController;
    use App\Http\Controllers\Admin\SubjectController;
    use App\Http\Controllers\Admin\LoadController;
    use App\Http\Controllers\Admin\InstructorController;
    use Illuminate\Support\Facades\Route;

    // Admin Auth Routes (accessible without admin auth)
    Route::prefix('admin')->middleware('guest:admin')->name('admin.')->group(function () {
        Route::get('login', [LoginController::class, 'create'])->name('login');
        Route::post('login', [LoginController::class, 'store']);
        
        Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
        Route::post('register', [RegisteredUserController::class, 'store']);
    });


    // Admin Protected Routes (require admin auth)
    Route::prefix('admin')->middleware(['auth:admin'])->name('admin.')->group(function () {
        Route::get('dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::post('logout', [LoginController::class, 'destroy'])->name('logout');
        
        Route::get('students/generate-pdf', [StudentController::class, 'generatePDF'])->name('students.generate-pdf');
        Route::resource('students', StudentController::class);
        Route::get('students/pdf', [StudentController::class, 'exportPDF'])->name('students.exportPDF');

        Route::resource('enroll', EnrollController::class)->only([
            'index', 'create', 'store', 'edit', 'update', 'destroy'
        ]);
        Route::get('enroll/pdf', [EnrollController::class, 'exportPDF'])->name('enroll.exportPDF');
        Route::get('enroll/generate-pdf', [EnrollController::class, 'generatePDF'])->name('enroll.generatePDF');

        Route::get('subjects/generate-pdf', [SubjectController::class, 'generatePDF'])->name('subjects.generate-pdf');
        Route::resource('subjects', SubjectController::class)->only([
            'index', 'create', 'store', 'edit', 'update', 'destroy'
        ]);
        Route::get('subjects/pdf', [SubjectController::class, 'exportPDF'])->name('subjects.exportPDF');

        Route::resource('loads', LoadController::class)->only([
            'index', 'create', 'store', 'edit', 'update', 'destroy'
        ]);
        Route::get('loads/pdf', [LoadController::class, 'exportPDF'])->name('loads.exportPDF');
        Route::get('loads/generate-pdf', [LoadController::class, 'generatePDF'])->name('loads.generatePDF');

        Route::resource('instructors', InstructorController::class)->only([
            'index', 'create', 'store', 'edit', 'update', 'destroy'
        ]);
        Route::get('instructors/pdf', [InstructorController::class, 'exportPDF'])->name('instructors.exportPDF');
        Route::get('instructors/generate-pdf', [InstructorController::class, 'generatePDF'])->name('instructors.generatePDF');
    });

    Route::prefix('admin')->middleware(['auth:admin'])->name('admin.')->group(function () {
        Route::get('profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::delete('profile', [AdminProfileController::class, 'destroy'])->name('profile.destroy');
        Route::patch('profile/update-avatar', [AdminProfileController::class, 'updateAvatar'])->name('profile.update.avatar');
    });

    Route::get('/admin/simple-pdf', [App\Http\Controllers\Admin\StudentController::class, 'simplePDF'])
    ->name('admin.students.simplePDF')
    ->middleware('auth:admin');

    require __DIR__.'/auth.php';
        