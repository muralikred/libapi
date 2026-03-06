<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BookController;
use App\Http\Controllers\Api\BorrowController;
use App\Http\Controllers\Api\HealthCheckController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/health-check', [HealthCheckController::class, 'index']);

Route::group(['prefix' => 'auth'], function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login'])->name('login');

    Route::group(['middleware' => 'auth:api'], function () {
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
        Route::get('me', [AuthController::class, 'me']);
        Route::put('me', [AuthController::class, 'updateProfile']);
        Route::post('profile-image', [AuthController::class, 'updateProfileImage']);
    });
});

Route::group(['middleware' => 'auth:api'], function () {
    // Dashboard
    Route::get('dashboard', [\App\Http\Controllers\Api\DashboardController::class, 'index']);

    // Books API - Viewing is allowed for all authenticated roles
    Route::get('books', [BookController::class, 'index']);
    Route::get('books/{id}', [BookController::class, 'show']);
    Route::get('books-search', [BookController::class, 'search']);

    // Books API - Modification only for admin/librarian
    Route::group(['middleware' => 'role:sysadmin,librarian'], function () {
        Route::post('books', [BookController::class, 'store']);
        Route::put('books/{id}', [BookController::class, 'update']);
        Route::delete('books/{id}', [BookController::class, 'destroy']);
    });

    // Borrowing API - Members can borrow/return
    Route::group(['middleware' => 'role:member,librarian,sysadmin'], function () {
        Route::post('borrow', [BorrowController::class, 'borrow']);
        Route::post('return', [BorrowController::class, 'return']);
        Route::get('borrow-history', [BorrowController::class, 'history']);
    });

    // Member Management API - Only admin/librarian
    Route::group(['middleware' => 'role:sysadmin,librarian'], function () {
        Route::get('members', [\App\Http\Controllers\Api\MemberController::class, 'index']);
        Route::post('members', [\App\Http\Controllers\Api\MemberController::class, 'store']);
        Route::get('members/{id}', [\App\Http\Controllers\Api\MemberController::class, 'show']);
        Route::put('members/{id}', [\App\Http\Controllers\Api\MemberController::class, 'update']);
        Route::delete('members/{id}', [\App\Http\Controllers\Api\MemberController::class, 'destroy']);
    });
});
