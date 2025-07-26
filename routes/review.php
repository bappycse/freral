<?php

use App\Http\Controllers\Review\ReviewController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'admin/reviews', 'as' => 'admin.', 'middleware' => ['auth']], function () {
    Route::get('list', [ReviewController::class, 'index'])->name('reviews.index');
    Route::get('create', [ReviewController::class, 'create'])->name('reviews.create');
    Route::post('store', [ReviewController::class, 'store'])->name('reviews.store');
    Route::get('reviews/{id}/edit', [ReviewController::class, 'edit'])->name('reviews.edit');
    Route::get('update/{id}', [ReviewController::class, 'update'])->name('reviews.update');
    Route::delete('delete/{id}', [ReviewController::class, 'destroy'])->name('reviews.delete');
});

//./vendor/bin/sail php artisan migrate --path=/database/migrations/2025_07_26_115702_create_reviews_table.php
//./vendor/bin/sail php artisan migrate:refresh  --path=/database/migrations/2025_07_26_115702_create_reviews_table.php
//./vendor/bin/sail php artisan migrate:rollback  --path=/database/migrations/2025_07_26_115702_create_reviews_table.php
