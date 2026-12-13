
<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

require base_path('Modules/Buku/routes/web.php');
require base_path('Modules/Peminjaman/routes/web.php');
require base_path('Modules/UserManagement/routes/web.php');

Route::get('/', fn () => redirect()->route('buku.index'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');
