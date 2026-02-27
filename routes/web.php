<?php

use Illuminate\Support\Facades\Route;
use App\Models\GenerateImage\Setting;

use App\Http\Controllers\GenerateImage\AdminController as GI_AdminController;
use App\Http\Controllers\GenerateImage\AuthController as GI_AuthController;
use App\Http\Controllers\GenerateImage\PublicController as GI_PublicController;
use App\Http\Controllers\GenerateImage\SettingController as GI_SettingController;

use App\Http\Controllers\DataCleaning\CleanController as DC_CleanController;
use App\Http\Controllers\DataCleaning\Api\TypesController as DC_TypesController;
use App\Http\Controllers\DataCleaning\Api\PricesController as DC_PricesController;
use App\Http\Controllers\DataCleaning\ExtractionSessionController as DC_SessionController;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Http\Controllers\AccessPortalController;
use Illuminate\Support\Facades\Artisan;


Route::get('/', [AccessPortalController::class, 'showLogin'])->name('home');
Route::get('/login-global', function() { return redirect()->route('home'); })->name('login'); 
Route::post('/login', [AccessPortalController::class, 'login'])->name('portal.login');
Route::post('/logout', [AccessPortalController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:admin'])->prefix('api/admin')->group(function() {
    Route::get('/users', [App\Http\Controllers\UserController::class, 'index'])->name('api.admin.users.index');
    Route::post('/users', [App\Http\Controllers\UserController::class, 'store'])->name('api.admin.users.store');

    Route::delete('/users/{id}', [App\Http\Controllers\UserController::class, 'destroy'])->name('api.admin.users.destroy');
    Route::post('/users/sync', [App\Http\Controllers\UserController::class, 'sync'])->name('api.admin.users.sync');

    // API Key Settings
    Route::get('/settings', function () {
        return response()->json([
            'openai_api_key' => Setting::getValue('openai_api_key') ?: '',
            'maps_api_key'   => Setting::getValue('maps_api_key') ?: '',
        ]);
    })->name('api.admin.settings.index');

    Route::post('/settings', function (Illuminate\Http\Request $request) {
        $data = $request->validate([
            'openai_api_key' => 'nullable|string',
            'maps_api_key'   => 'nullable|string',
        ]);
        Setting::setValue('openai_api_key', $data['openai_api_key'] ?? '');
        Setting::setValue('maps_api_key', $data['maps_api_key'] ?? '');
        return response()->json(['success' => true, 'message' => 'Pengaturan API berhasil disimpan.']);
    })->name('api.admin.settings.update');
});

Route::get('/admin', function () {
    return view('admin');
})->middleware(['auth', 'role:admin'])->name('admin');

Route::middleware(['auth', 'role:admin,data_cleaning,telemarketing'])->get('/data-cleaning', [DC_CleanController::class, 'index'])->name('data-cleaning.index');

Route::prefix('generate-image')->name('generate-image.')->group(function () {
    
    Route::get('/', [GI_PublicController::class, 'showForm'])->name('form.public');
    Route::post('/', [GI_PublicController::class, 'storeForm'])->name('form.store');
    
    Route::post('/api/parse-maps-link', [GI_PublicController::class, 'parseMapsLink'])->name('api.parse-maps-link');
    
    Route::get('/login', [GI_AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [GI_AuthController::class, 'login'])->name('login.post');
    Route::post('/logout', [GI_AuthController::class, 'logout'])->name('logout');

    Route::middleware(['auth', 'role:admin,gen_image,super_gen_image'])->group(function () {
        Route::get('/admin', [GI_AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        Route::get('/admin/billboard/{id}', [GI_AdminController::class, 'showBillboard'])->name('admin.billboard.show');
        Route::get('/admin/billboard/{id}/edit', [GI_AdminController::class, 'edit'])->name('admin.billboard.edit');
        Route::put('/admin/billboard/{id}', [GI_AdminController::class, 'update'])->name('admin.billboard.update');
        Route::post('/admin/billboard/{id}/upload-image', [GI_AdminController::class, 'uploadVendorImage'])->name('admin.billboard.uploadImage');
        Route::get('/admin/billboard/{billboard}/vendor-image', [GI_AdminController::class, 'vendorImage'])->name('admin.billboard.vendorImage');
        Route::delete('/admin/billboard/{id}', [GI_AdminController::class, 'destroy'])->name('admin.billboard.destroy');
        
        Route::get('/admin/extract', [GI_AdminController::class, 'showExtractPage'])->name('admin.extract.page');
        Route::post('/admin/extract', [GI_AdminController::class, 'extractImage'])->name('admin.extract');
        Route::post('/admin/extract/save', [GI_AdminController::class, 'storeAIData'])->name('admin.extract.save');

        Route::put('/admin/billboard/{billboard}/arrow', [GI_AdminController::class, 'updateArrow'])
            ->name('admin.billboard.updateArrow');

        Route::put('/admin/billboard/{billboard}/streetview', [GI_AdminController::class, 'updateStreetView'])
            ->name('admin.billboard.updateStreetView');

        Route::put('/admin/billboard/{billboard}/coordinates', [GI_AdminController::class, 'updateCoordinates'])
            ->name('admin.billboard.updateCoordinates');

        Route::put('/admin/billboard/{billboard}/validation-box', [GI_AdminController::class, 'updateValidationBox'])
            ->name('admin.billboard.updateValidationBox');

        Route::get('/admin/billboard/{billboard}/streetview-image', [GI_AdminController::class, 'streetViewImage'])
            ->name('admin.billboard.streetViewImage');

        Route::post('/admin/billboard/{billboard}/streetview-capture', [GI_AdminController::class, 'captureStreetView'])
            ->name('admin.billboard.captureStreetView');

        Route::post('/admin/billboard/{billboard}/detect-object', [GI_AdminController::class, 'detectObject'])
            ->name('admin.billboard.detectObject');
        
        Route::get('/admin/settings', [GI_SettingController::class, 'edit'])->name('admin.settings.edit');
        Route::post('/admin/settings', [GI_SettingController::class, 'update'])->name('admin.settings.update');
    });
});

Route::get('/share/session/{id}', [DC_SessionController::class, 'showPublicSession'])->name('share.session.show');

Route::middleware(['auth', 'role:admin,auto_harga'])->prefix('auto-harga')->group(function () {
    Route::get('/', function () { return view('data-cleaning.auto-harga'); });
});

Route::middleware(['auth', 'role:admin,data_cleaning,auto_harga,telemarketing'])->group(function () {
    
    Route::post('/dc-login', [DC_CleanController::class, 'login']); 
    
    Route::get('/leads', [DC_CleanController::class, 'getLeads']);
    Route::post('/leads/bulk-store', [DC_CleanController::class, 'bulkStore']);
    Route::post('/leads/bulk-update', [DC_CleanController::class, 'bulkUpdate']);
    Route::get('/leads/stats', [DC_CleanController::class, 'stats']);
    
    Route::delete('/leads/destroy', [DC_CleanController::class, 'destroy']);
    
    Route::post('/dc-logout', [DC_CleanController::class, 'logout']); 
    Route::get('/me', [DC_CleanController::class, 'me']);
    
    Route::get   ('/types',        [DC_TypesController::class, 'index']);
    Route::post  ('/types',        [DC_TypesController::class, 'store']);
    Route::put   ('/types/{type}', [DC_TypesController::class, 'update']);
    Route::delete('/types/{type}', [DC_TypesController::class, 'destroy']);
    
    Route::get   ('/prices',             [DC_PricesController::class, 'index']);
    Route::post  ('/prices',             [DC_PricesController::class, 'store']);
    Route::post  ('/prices/import',      [DC_PricesController::class, 'bulkImport']);
    Route::put   ('/prices/{price}',     [DC_PricesController::class, 'update']);
    Route::delete('/prices/{price}',     [DC_PricesController::class, 'destroy']);
    Route::delete('/prices',             [DC_PricesController::class, 'destroyAll']);
    
    Route::get('/sessions', [DC_SessionController::class, 'index']);
    Route::post('/sessions', [DC_SessionController::class, 'store']);
    Route::get('/sessions/{id}', [DC_SessionController::class, 'show']);
    Route::delete('/sessions/{id}', [DC_SessionController::class, 'destroy']);
});



