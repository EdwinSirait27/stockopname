<?php

use App\Http\Controllers\dashboardController;
use App\Http\Controllers\ScanbarcodeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ButtonsController;
use App\Http\Controllers\dashboardAdminController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\UserRoleController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\dasboardPenginputController;
use App\Http\Controllers\CurrentdbController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\DbController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
// Route::redirect('/', '/dashboard-general-dashboard');
Route::middleware('guest')->group(function () {
    Route::get('/', function (LoginController $controller) {
        return Auth::check() ? redirect('/dashboard') : $controller->index();
    })->name('login');
    Route::post('/auth-login', [LoginController::class, 'login'])->middleware('throttle:login')->name('auth-login.login');
});
Route::middleware(['auth', 'role:Bos'])->group(function () {
    Route::post('/auth-register', [RegisterController::class, 'register'])->name('auth-register.register');
    Route::get('/auth-register', [RegisterController::class, 'index'])->name('auth-register.auth-register');
  Route::post('/opname/{opname_id}/approve-all', [dashboardController::class, 'approveAll'])
    ->name('opname.approveAll');



    Route::post('/scan-barcode', [ScanbarcodeController::class, 'scanBarcode'])->name('scan.barcode');
    Route::get('/scanbarcode', function () {
        return view('pages.scanbarcode');
    })->name('scan.page');
    Route::get('/blank-page', function () {
        return view('pages.blank-page', ['type_menu' => '']);
    });
    Route::get('/importso/use/{opname_id}', [dashboardController::class, 'indexso'])->name('importso.use');
    Route::post('/Importso/{opname_id}', [dashboardController::class, 'Importso'])->name('Importso.use');
    Route::get('/Importso/downloadso/{filename}', [dashboardController::class, 'downloadso'])->name('Importso.downloadso');
    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.index');
    Route::get('roles/create', [RoleController::class, 'create'])->name('roles.create');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/edit/{id}', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{id}', [RoleController::class, 'update'])->name('roles.update');
    Route::get('/role/role', [RoleController::class, 'getRoles'])->name('role.role');
    Route::get('/permissions', [PermissionController::class, 'index'])
        ->name('permissions.index');
    Route::get('permissions/create', [PermissionController::class, 'create'])->name('permissions.create');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store');
    Route::get('/permissions/edit/{id}', [PermissionController::class, 'edit'])->name('permissions.edit');
    Route::put('/permissions/{id}', [PermissionController::class, 'update'])->name('permissions.update');
    Route::get('/permissions/permissions', [PermissionController::class, 'getPermissions'])->name('permissions.permissions');

    Route::match(['get', 'post'], '/DB', [DbController::class, 'index'])->name('DB.index');
    Route::get('/mstock/mstock', [DbController::class, 'getMstock'])->name('mstock.mstock');
    Route::post('/import-stock', [DbController::class, 'import'])->name('stock.import');
    
    Route::get('/buttons', [ButtonsController::class, 'index'])->name('buttons.index');
    Route::get('/buttons/buttons', [ButtonsController::class, 'getButtons'])->name('buttons.buttons');
    Route::get('/buttons/edit/{id}', [ButtonsController::class, 'edit'])->name('buttons.edit');
    Route::put('/buttons/{id}', [ButtonsController::class, 'update'])->name('buttons.update');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/users', [UserController::class, 'getUsers'])->name('users.users');
    Route::get('/users/edit/{hashedId}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{hashedId}', [userController::class, 'update'])->name('users.update');

    Route::get('/Currentdb', [CurrentdbController::class, 'index'])->name('Currentdb.index');
    Route::get('/currentdb/currentdb', [CurrentdbController::class, 'getCurrentdb'])->name('currentdb.currentdb');
    Route::get('/import-progress', function () {
        return response()->json([
            'progress' => Cache::get('import_progress', 0),
            'done' => Cache::get('import_progress_done', false),
        ]);
    })->name('import.progress');

    // Halaman Show Item berdasarkan form_number
    // Endpoint DataTables untuk item berdasarkan form_number
    // routes/web.php
    Route::get('/opname/printitem/{opname_sub_location_id}', [dashboardController::class, 'printitem'])
        ->name('opname.printitem');
});
// Bos dan Admin: daftar opname, rak, item rak, dan export Excel.
// Admin melihat semua lokasi; import, approve, dan cetak tetap khusus Bos.
Route::middleware(['auth', 'role:Bos|Admin'])->group(function () {
    Route::get('/dashboard', [dashboardController::class, 'index'])->name('dashboard');
    Route::get('/posopname/posopname', [dashboardController::class, 'getPosopnames'])->name('posopname.posopname');
    Route::get('/showdashboard/{opname_id}', [dashboardController::class, 'show'])->name('pages.showdashboard');
    Route::get('/posopnamesublocations/posopnamesublocations', [dashboardController::class, 'getPosopnamesublocations'])->name('posopnamesublocations.posopnamesublocations');
    Route::get('/opname/showitem/{opname_sub_location_id}', [dashboardController::class, 'showitem'])
        ->name('opname.showitem');
    // Export item rak ke Excel (kolom sama dengan tabel showitem)
    Route::get('/opname/showitem/{opname_sub_location_id}/export', [dashboardController::class, 'exportshowitem'])
        ->name('opname.showitem.export');
    Route::get('/opname/getshowitem', [dashboardController::class, 'getshowitem'])
        ->name('opname.getshowitem');
});

Route::middleware(['auth', 'role:Admin'])->group(function () {
    // Alamat lama Admin, diarahkan ke dashboard bersama
    Route::get('/dashboardadmin', fn () => redirect()->route('dashboard'))->name('dashboardadmin');
});

/*
 * Halaman lama khusus Admin, dinonaktifkan: Admin sekarang memakai dashboard,
 * showdashboard, dan opname/showitem bersama Bos (tanpa import, approve, dan cetak).
 *
 * Route::middleware(['auth', 'role:Admin'])->group(function () {
 * 
 *     Route::get('/dashboardadmin', [dashboardAdminController::class, 'index'])->name('dashboardadmin');
 *     Route::get('/posopnameadmin/posopnameadmin', [dashboardAdminController::class, 'getPosopnamesadmin'])->name('posopnameadmin.posopnameadmin');
 *     
 *     Route::get('/importsoadmin/use/{opname_id}', [dashboardAdminController::class, 'indexsoadmin'])->name('importsoadmin');
 *     Route::post('/importsoadmin/{opname_id}', [dashboardAdminController::class, 'importsoadmin'])->name('importsoadmin.use');
 *     Route::get('/importsoadmin/downloadsoadmin/{filename}', [dashboardAdminController::class, 'downloadsoadmin'])->name('importsoadmin.downloadsoadmin');
 *     Route::get('/showdashboardadmin/{opname_id}', [dashboardAdminController::class, 'showadmin'])->name('pages.showdashboardadmin');
 *     Route::get('/posopnamesublocationsadmin/posopnamesublocationsadmin', [dashboardAdminController::class, 'getPosopnamesublocationsadmin'])->name('posopnamesublocationsadmin.posopnamesublocationsadmin');
 *       Route::get('/opname/showitemadmin/{opname_sub_location_id}', [dashboardAdminController::class, 'showitemadmin'])
 *         ->name('opname.showitemadmin');
 *     Route::get('/opname/getshowitemadmin', [dashboardAdminController::class, 'getshowitemadmin'])
 *         ->name('opname.getshowitemadmin');
 *       Route::get('/opname/printitemadmin/{opname_sub_location_id}', [dashboardAdminController::class, 'printitemadmin'])
 *         ->name('opname.printitemadmin');
 * });
 */
Route::middleware(['auth', 'role:Admin|Bos|Penginput'])->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::put('/features-profile/update', [UserRoleController::class, 'updatePassword'])->name('features-profile.update');
    Route::put('/features-profile', [UserRoleController::class, 'index'])->name('features-profile');
    Route::get('/features-profile', function () {
        return view('pages.features-profile', ['type_menu' => 'features']);
    });
});
Route::middleware(['auth', 'role:Penginput'])->group(function () {
    Route::get('/dashboardpenginput/{opname_id}', [dasboardPenginputController::class, 'show'])->name('dashboardpenginput');
    Route::get('/posopnamesublocationpenginput/posopnamesublocationpenginput', [dasboardPenginputController::class, 'getPosopnamesublocationspenginput'])->name('posopnamesublocationpenginput.posopnamesublocationpenginput');
    Route::get('/scan/{opname_sub_location_id}', [dasboardPenginputController::class, 'scan'])->name('scan');
    Route::post('/scan/{opname_sub_location_id}', [dasboardPenginputController::class, 'scanPost'])->name('scan.post');
  Route::get('/posopname/items/{id}', [dasboardPenginputController::class, 'getPosopnameItems'])
    ->name('posopname.items');
Route::post('/posopname/{opname_sub_location_id}/scan-preview', [dasboardPenginputController::class, 'scanBarcodePreview'])
    ->name('posopname.scanBarcodePreview');
Route::post('/save-scanned-item/{opname_sub_location_id}', [dasboardPenginputController::class, 'saveScannedItem']);
Route::get('/posopname-item/{id}', [dasboardPenginputController::class, 'showposopnameitem']);
Route::put('/posopname-item/{id}', [dasboardPenginputController::class, 'update']);
Route::post('/posopnamesublocation/{id}/req-print', [dasboardPenginputController::class, 'reqPrint'])
    ->name('posopnamesublocation.reqPrint');

});
Route::get('/redirect-by-role', function () {
    $user = Auth::user();

    if ($user->hasRole('Bos')) {
        return redirect('/dashboard');
    } elseif ($user->hasRole('Admin')) {
        return redirect('/dashboard');
    } elseif ($user->hasRole('Penginput')) {
        $opnameId = $user->location_id;
        if (!$opnameId) {
            return redirect('/')->withErrors(['error' => 'Location ID tidak ditemukan.']);
        }
        return redirect("/dashboardpenginput/{$opnameId}");
    }
    return redirect('/dashboard');
})->middleware('auth');
