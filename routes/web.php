<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\Kasir\KasirDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\ItemController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\StockMovementController;

/*
|--------------------------------------------------------------------------
| ROOT → Redirect ke login
|--------------------------------------------------------------------------
*/
Route::redirect('/', '/login');

/*
|--------------------------------------------------------------------------
| DASHBOARD AUTO-REDIRECT BERDASARKAN ROLE
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {

    $role = auth()->user()->role;

    return match ($role) {
        'admin', 'owner' => redirect()->route('admin.dashboard'),
        'kasir'          => redirect()->route('kasir.dashboard'),
        'user'           => redirect()->route('user.dashboard'),
        default          => abort(403),
    };

})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin,owner'])
    ->group(function () {

        // Dashboard Admin
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        /*
        |--------------------------------------------------------------------------
        | RESOURCE ROUTES (FULL CRUD)
        |--------------------------------------------------------------------------
        | Ini otomatis membuat:
        | - admin.items.index
        | - admin.items.create
        | - admin.items.store
        | - admin.items.edit
        | - admin.items.update
        | - admin.items.destroy
        | dan seterusnya...
        |--------------------------------------------------------------------------
        */

        Route::resource('items', ItemController::class);
        Route::resource('categories', CategoryController::class);   // FIXED
        Route::resource('suppliers', SupplierController::class);    // FIXED
        Route::resource('users', AdminUserController::class);
        Route::resource('stock_movements', StockMovementController::class);
    });

/*
|--------------------------------------------------------------------------
| KASIR AREA
|--------------------------------------------------------------------------
*/
Route::prefix('kasir')
    ->name('kasir.')
    ->middleware(['auth', 'role:kasir'])
    ->group(function () {
        Route::get('/dashboard', [KasirDashboardController::class, 'index'])
            ->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| USER AREA
|--------------------------------------------------------------------------
*/
Route::prefix('user')
    ->name('user.')
    ->middleware(['auth', 'role:user'])
    ->group(function () {
        Route::get('/dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');
    });

/*
|--------------------------------------------------------------------------
| PROFILE SYSTEM
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    Route::put('/profile', function (\Illuminate\Http\Request $request) {

        $user = $request->user();

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update($request->only('name','email'));

        return back()->with('status','Profile updated');
    })->name('profile.update');

    Route::get('items/pdf', [ItemController::class, 'pdf'])->name('items.pdf');

});

/*
|--------------------------------------------------------------------------
| LARAVEL AUTH DEFAULT
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';
