<?php

use Azuriom\Plugin\Staff\Controllers\Admin\AdminController;
use Azuriom\Plugin\Staff\Controllers\Admin\SettingController;
use Azuriom\Plugin\Staff\Controllers\Admin\TagController;
use Illuminate\Support\Facades\Route;

Route::middleware('can:staff.admin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('index');

    // Les formulaires vivent dans la page index : edit y redirige en ouvrant la bonne fiche.
    Route::resource('staff', AdminController::class)->except(['index', 'create', 'show']);
    Route::post('staff/update-order', [AdminController::class, 'updateOrder'])->name('staff.update-order');
    Route::post('staff/{staff}/attachments', [AdminController::class, 'storeAttachment'])->name('staff.attachments.store');
    Route::post('attachments/{pendingId}', [AdminController::class, 'pendingAttachment'])->name('attachments.pending');

    Route::resource('tags', TagController::class)->only(['store', 'edit', 'update', 'destroy']);
    Route::post('tags/update-order', [TagController::class, 'updateOrder'])->name('tags.update-order');

    Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
});
