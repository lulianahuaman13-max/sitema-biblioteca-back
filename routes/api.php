<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

/*Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});*/

/**
 *
 * Auth Passport
 *
*/

Route::post('login', [App\Http\Controllers\PassportAuthController::class, 'login']);
Route::middleware('auth:api')->post('logout', [App\Http\Controllers\PassportAuthController::class, 'logout']);

/**
 *
 * Admin
 *
*/

// User
Route::apiResource('admin/user', App\Http\Controllers\Api\Admin\UserController::class)->only(['index', 'store', 'update']);
Route::get('admin/user/reset-password/{user_id}', [App\Http\Controllers\Api\Admin\UserController::class, 'resetPassword']);
Route::put('admin/user/state/{id}', [App\Http\Controllers\Api\Admin\UserController::class, 'updateState']);

// Role
Route::apiResource('admin/role', App\Http\Controllers\Api\Admin\RoleController::class)->only(['index', 'store', 'update']);

//Author
Route::apiResource('admin/author', App\Http\Controllers\Api\Admin\AuthorController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('admin/author/filter', [App\Http\Controllers\Api\Admin\AuthorController::class, 'indexFilter']);
Route::put('admin/author/state/{id}', [App\Http\Controllers\Api\Admin\AuthorController::class, 'updateState']);

//Book
Route::apiResource('admin/book', App\Http\Controllers\Api\Admin\BookController::class)->only(['index', 'store', 'destroy']);
Route::get('admin/book/filter', [App\Http\Controllers\Api\Admin\BookController::class, 'indexFilter']);
Route::put('admin/book/state/{id}', [App\Http\Controllers\Api\Admin\BookController::class, 'updateState']);
Route::post('admin/book/update/{id}', [App\Http\Controllers\Api\Admin\BookController::class, 'update']);
Route::post('admin/book-import', [App\Http\Controllers\Api\Admin\BookController::class, 'storeExcel']);

//Editorial
Route::apiResource('admin/editorial', App\Http\Controllers\Api\Admin\EditorialController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('admin/editorial/filter', [App\Http\Controllers\Api\Admin\EditorialController::class, 'indexFilter']);
Route::put('admin/editorial/state/{id}', [App\Http\Controllers\Api\Admin\EditorialController::class, 'updateState']);

//Loan
Route::apiResource('admin/loan', App\Http\Controllers\Api\Admin\LoanController::class)->only(['store', 'update', 'destroy']);
Route::post('admin/loans', [App\Http\Controllers\Api\Admin\LoanController::class, 'index']);
Route::post('admin/loan/report', [App\Http\Controllers\Api\Admin\LoanController::class, 'report']);

//Matter
Route::apiResource('admin/matter', App\Http\Controllers\Api\Admin\MatterController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('admin/matter/filter', [App\Http\Controllers\Api\Admin\MatterController::class, 'indexFilter']);
Route::put('admin/matter/state/{id}', [App\Http\Controllers\Api\Admin\MatterController::class, 'updateState']);

//Section
Route::apiResource('admin/section', App\Http\Controllers\Api\Admin\SectionController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('admin/section/filter', [App\Http\Controllers\Api\Admin\SectionController::class, 'indexFilter']);
Route::put('admin/section/state/{id}', [App\Http\Controllers\Api\Admin\SectionController::class, 'updateState']);

//Degree
Route::apiResource('admin/degree', App\Http\Controllers\Api\Admin\DegreeController::class)->only(['index', 'store', 'update', 'destroy']);
Route::get('admin/degree/filter', [App\Http\Controllers\Api\Admin\DegreeController::class, 'indexFilter']);
Route::put('admin/degree/state/{id}', [App\Http\Controllers\Api\Admin\DegreeController::class, 'updateState']);

//Student
Route::apiResource('admin/student', App\Http\Controllers\Api\Admin\StudentController::class)->only(['store', 'update', 'destroy']);
Route::post('admin/students', [App\Http\Controllers\Api\Admin\StudentController::class, 'index']);
Route::get('admin/student/filter', [App\Http\Controllers\Api\Admin\StudentController::class, 'indexFilter']);
Route::post('admin/student-import', [App\Http\Controllers\Api\Admin\StudentController::class, 'storeExcel']);

//TypeStudent
Route::apiResource('admin/type-student', App\Http\Controllers\Api\Admin\TypeStudentController::class)->only(['index']);

//Setting
Route::apiResource('admin/setting', App\Http\Controllers\Api\Admin\SettingController::class)->only(['index', 'update']);

//Student Card
Route::get('admin/student-card/{id}', [App\Http\Controllers\Api\Admin\StudentCardController::class, 'getStudentCard']);
Route::post('admin/students-card', [App\Http\Controllers\Api\Admin\StudentCardController::class, 'getStudentsCard']);

/**
 *
 * User
 *
*/

//User
Route::apiResource('user/user', App\Http\Controllers\Api\User\UserController::class)->only(['update']);
Route::put('user/update-password/{user_id}', [App\Http\Controllers\Api\User\UserController::class, 'updatePassword']);

// Notifications
Route::apiResource('user/notification', App\Http\Controllers\Api\User\NotificationController::class)->only(['show', 'update']);


