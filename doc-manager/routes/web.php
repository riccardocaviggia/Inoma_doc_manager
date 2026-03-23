<?php

use App\Http\Controllers\Auth\VerifyNewEmailController;
use App\Http\Controllers\DocController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\UserController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
})->name('welcome');

/*Route::get('/manage', function () {
    $user = Auth::user();
    return Inertia::render('Manage', [
        'is_administrator' => (bool) $user->is_administrator,
    ]);
})->middleware(['auth', 'verified'])->name('manage');*/

/*Route::get('/dashboard', function () {
    $user = Auth::user();
    return Inertia::render('Dashboard', [
        'is_administrator' => (bool) $user->is_administrator,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');*/

Route::controller(SettingsController::class)
    ->middleware('auth')
    ->group(function () {
        Route::get('/settings', 'numberOfUsers')->name('settings');
        Route::post('/settings/user/enable/{id}', 'enableUser')->name('settings.user.enable');
        Route::post('/settings/user/disable/{id}', 'disableUser')->name('settings.user.disable');
        Route::post('/settings/category/create', 'createCategory')->name('settings.category.create');
        Route::put('/settings/category/update', 'updateCategory')->name('settings.category.update');
        Route::delete('/settings/category/delete/{id}', 'deleteCategory')->name('settings.category.delete');
    });

Route::controller(TwoFactorController::class)
    ->group(function () {
        Route::get('/2fa/login', 'twoFALogin')->name('2fa.login');
        Route::post('/2fa/login/verify', 'verifyTwoFALogin')->name('2fa.login.verify');
    });


Route::controller(TwoFactorController::class)
    ->middleware('auth')
    ->group(function () {
    Route::get('/2fa/setup', 'show')->name('2fa.show');
    Route::post('/2fa/enable', 'enable')->name('2fa.enable');
    Route::get('/2fa/disable', 'showDisable')->name('2fa.disable.show');
    Route::post('/2fa/disable/verify', 'verifyDisable')->name('2fa.disable.verify');
    Route::post('/2fa/disable', 'disable')->name('2fa.disable');
    Route::post('/2fa/verify', 'verify')->name('2fa.verify');
    Route::post('/2fa/recovery-codes', 'regenerateRecoveryCodes')->name('2fa.recovery-codes');
});

Route::controller(ProfileController::class)
    ->middleware('auth')
    ->group(function () {
    Route::get('/profile', 'edit')->name('profile.edit');
    Route::patch('/profile', 'update')->name('profile.update');
    Route::patch('/profile/update-username', 'updateUsername')->name('profile.update.username');
    Route::patch('/profile/update-email', 'updateEmail')->name('profile.update.email');
    Route::delete('/profile', 'destroy')->name('profile.destroy');
});

Route::controller(DocController::class)
    ->middleware('auth')
    ->group(function () {
        Route::get('/dashboard','numberOfDocuments')->name('dashboard');
        Route::get('/documents','showDocs')->name('documents.show');
        Route::get('/my-documents','showMyDocs')->name('myDocuments.show');
        Route::get('/documents/shared','showSharedDocs')->name('documents.shared');
        Route::get('/documents/starred','showStarredDocs')->name('documents.starred');
        Route::get('/trash','showTrash')->name('documents.trash');
        Route::post('/documents/download','download')->name('documents.download');
        Route::post('/trash/empty','emptyTrash')->name('trash.empty');
        Route::post('/trash/restore','restoreDocuments')->name('trash.restore');
        Route::post('/documents/delete','deleteDocuments')->name('documents.delete');
        Route::post('/documents/upload','store')->name('documents.upload');
        Route::post('/documents/modify','modifyDocument')->name('document.modify');
        Route::post('/documents/favourites/add','addToFavourites')->name('documents.favourites.add');
        Route::post('/documents/favourites/remove','removeFromFavourites')->name('documents.favourites.remove');

});


require __DIR__.'/auth.php';
