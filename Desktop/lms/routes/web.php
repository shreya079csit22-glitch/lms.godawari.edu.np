<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\IssueController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\DepartmentController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/




// show login page
Route::get('/', function () {
    return view('login.login');
})->name('admin.login.page');

// handle login
Route::post('/', [AdminAuthController::class, 'login'])
    ->name('admin.login');

/* ================= ADMIN DASHBOARD ================= */


Route::middleware('auth:admin')->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
        ->name('admin.logout');

    Route::resource('departments', DepartmentController::class);

    Route::get('/departments', [DepartmentController::class, 'index'])
        ->name('departments.index');


    Route::get('/category', [DepartmentController::class, 'category_index'])
        ->name('category.index');

    Route::get('category/create', [DepartmentController::class, 'category_create'])->name('category.create');

    Route::post('category/create', [DepartmentController::class, 'category_store'])->name('category.store');

    Route::get('/category/{id}/edit', [DepartmentController::class, 'category_edit'])
        ->name('category.edit');

    Route::put('/category/{id}', [DepartmentController::class, 'category_update'])
        ->name('category.update');

    Route::delete('/category/{id}', [DepartmentController::class, 'category_destroy'])
        ->name('category.destroy');

    /* ================= STUDENT ROUTES ================= */

    Route::get('/student/index', [StudentController::class, 'index'])->name('student.index');
    Route::get('/student/create', [StudentController::class, 'create'])->name('student.create');
    Route::post('/student/store', [StudentController::class, 'store'])->name('student.store');

    Route::get('/student/{id}/edit', [StudentController::class, 'edit'])->name('student.edit');
    Route::put('/student/{id}', [StudentController::class, 'update'])->name('student.update');
    Route::delete('/student/{id}', [StudentController::class, 'destroy'])->name('student.destroy');
    /* ================= BOOK ROUTES (FULL CRUD) ================= */

    Route::get('/book/index', [BookController::class, 'index'])->name('books.index');
    Route::get('/book/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/book/store', [BookController::class, 'store'])->name('books.store');

    Route::get('/book/{id}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/book/{id}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/book/{id}', [BookController::class, 'destroy'])->name('books.destroy');

    /* ================= ISSUE ROUTES ================= */

    Route::get('/issue', [IssueController::class, 'index'])->name('issue.index');

    Route::get('/issue/show', [IssueController::class, 'show'])->name('issue.show');

    Route::get('/issue/store', [IssueController::class, 'store'])->name('issue.store');

    // Return workflow (Professional version)
    Route::get('/issue/return/{id}', [IssueController::class, 'returnPage'])
        ->name('issue.return.page');

    Route::get('/issue/return', [IssueController::class, 'returnBook'])
        ->name('issue.return');

    /* ================= AUTH ================= */
});



/* ================= TEST ================= */

Route::get('/test', function () {
    return view('test');
});
