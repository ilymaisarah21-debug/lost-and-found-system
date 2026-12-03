
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemReportController;
use App\Http\Controllers\UserController;

// Redirect homepage to Item Reports
Route::redirect('/', '/item-reports');

// Item Reports CRUD Routes
Route::get('/item-reports', [ItemReportController::class, 'index'])
    ->name('item-reports.index');

Route::get('/item-reports/create', [ItemReportController::class, 'create'])
    ->name('item-reports.create');

Route::post('/item-reports', [ItemReportController::class, 'store'])
    ->name('item-reports.store');

Route::get('/item-reports/{id}', [ItemReportController::class, 'show'])
    ->name('item-reports.show');

Route::get('/item-reports/{id}/edit', [ItemReportController::class, 'edit'])
    ->name('item-reports.edit');

Route::put('/item-reports/{id}', [ItemReportController::class, 'update'])
    ->name('item-reports.update');

Route::delete('/item-reports/{id}', [ItemReportController::class, 'destroy'])
    ->name('item-reports.destroy');

Route::resource('users', UserController::class)->except(['show']);
