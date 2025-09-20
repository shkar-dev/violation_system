<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddSmartMeterController;
use App\Http\Controllers\RoleController;
use App\Models\TmpImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
Route::get('/test', \App\Livewire\TestComponent::class)->name('test');
Route::get('/test1', \App\Livewire\TestComponent1::class)->name('test1');
Route::get('/violation', \App\Livewire\Violation::class)->name('violation');
Route::get('/smartMeter', \App\Livewire\Pages\SmartMeter::class)->name('dashboard.smartMeter');
Route::get('/addSmartMeter', \App\Livewire\Pages\AddSmartMeter::class)->name('dashboard.addSmartMeter');
Route::post('/storeSmartMeter', [AddSmartMeterController::class, 'storeSmartMeter'])->name('dashboard.storeSmartMeter');

Route::get('/role', \App\Livewire\Pages\Role::class)->name('dashboard.role');
Route::post('/addRole', [RoleController::class, 'add'])->name('dashboard.role.add');
Route::post('/deleteRole', [RoleController::class, 'deleteRole'])->name('dashboard.role.delete');

Route::get('/users', \App\Livewire\Pages\AppUsers::class)->name('dashboard.appUsers');
Route::post('/storeUser', [AccountController::class, 'store'])->name('dashboard.user.store');
Route::post('/deleteUser', [AccountController::class, 'deleteUser'])->name('dashboard.user.delete');
Route::post('/deleteMeter', [AddSmartMeterController::class, 'deleteMeter'])->name('dashboard.deleteMeter');
Route::post('/upload', function (Request $request) {
    $path = [];
    try {
        $filePath = '';
        DB::beginTransaction();
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $filePath = $file->store('uploads', 'public');
                array_push($path, $filePath);
                TmpImage::create([
                    'image_path' => $filePath,
                ]);
            }
        }
        DB::commit();
        return $filePath;
    } catch (Exception $e) {
        DB::rollBack();
        Log::error($e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
});
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
