<?php

use App\Http\Controllers\Admin\ActivityController;
use App\Http\Controllers\Admin\AppointmentController;
use App\Http\Controllers\Admin\AwardController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CourseController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DegreeController;
use App\Http\Controllers\Admin\GalleryAlbumController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\PublicationController;
use App\Http\Controllers\Admin\ResearchAreaController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupervisionController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::redirect('login', '/login')->name('login.redirect');

    Route::middleware(['auth', 'admin'])->group(function (): void {
        Route::get('/', DashboardController::class)->name('dashboard');

        Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');

        Route::resource('publications', PublicationController::class)->parameters(['publications' => 'record']);
        Route::resource('projects', ProjectController::class)->parameters(['projects' => 'record']);
        Route::resource('research-areas', ResearchAreaController::class)->parameters(['research-areas' => 'record']);
        Route::resource('courses', CourseController::class)->parameters(['courses' => 'record']);
        Route::resource('supervisions', SupervisionController::class)->parameters(['supervisions' => 'record']);
        Route::resource('books', BookController::class)->parameters(['books' => 'record']);
        Route::resource('awards', AwardController::class)->parameters(['awards' => 'record']);
        Route::resource('activities', ActivityController::class)->parameters(['activities' => 'record']);
        Route::resource('gallery-albums', GalleryAlbumController::class)->parameters(['gallery-albums' => 'record']);
        Route::resource('gallery-items', GalleryItemController::class)->parameters(['gallery-items' => 'record']);
        Route::resource('degrees', DegreeController::class)->parameters(['degrees' => 'record']);
        Route::resource('appointments', AppointmentController::class)->parameters(['appointments' => 'record']);

        Route::resource('messages', MessageController::class)
            ->only(['index', 'show', 'update', 'destroy'])
            ->parameters(['messages' => 'message']);

        Route::resource('media', MediaController::class)
            ->only(['index', 'store', 'destroy'])
            ->parameters(['media' => 'medium']);
    });
});
