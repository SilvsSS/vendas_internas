<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Models\Equipment;
use Illuminate\Support\Facades\Route;

// Catálogo público
Route::get('/', fn () => view('pages.catalog'))->name('catalog');

Route::get('/equipamentos/{slug}', function (string $slug) {
    $equipment = Equipment::with(['images', 'category'])
        ->where('slug', $slug)
        ->firstOrFail();

    return view('pages.equipment-detail', compact('equipment'));
})->name('equipment.show');

// Admin — autenticação (sem middleware)
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->name('admin.login.post');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin — rotas protegidas
Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {
    Route::get('/equipamentos', fn () => view('admin.equipment'))->name('equipment');
    Route::get('/intencoes-de-compra', fn () => view('admin.purchase-intents'))->name('purchase-intents');
});
