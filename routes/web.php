<?php

use App\Http\Controllers\DatabaseMigrationController;
use App\Http\Controllers\OptimizeClearController;
use App\Http\Controllers\StorageLinkController;
use App\Http\Controllers\StoragePermissionController;
use App\Livewire\Pages\AboutPage;
use App\Livewire\Pages\ArticleDetailPage;
use App\Livewire\Pages\ArticleIndexPage;
use App\Livewire\Pages\CatalogPage;
use App\Livewire\Pages\ContactPage;
use App\Livewire\Pages\GalleryPage;
use App\Livewire\Pages\HomePage;
use App\Livewire\Pages\ProductDetailPage;
use Illuminate\Support\Facades\Route;

Route::get('/', HomePage::class)->name('home');
Route::get('/tentang-kami', AboutPage::class)->name('about');
Route::get('/produk', CatalogPage::class)->name('products.index');
Route::get('/produk/{slug}', ProductDetailPage::class)->name('products.show');
Route::get('/galeri', GalleryPage::class)->name('gallery');
Route::get('/kontak', ContactPage::class)->name('contact');
Route::get('/artikel', ArticleIndexPage::class)->name('articles.index');
Route::get('/artikel/{slug}', ArticleDetailPage::class)->name('articles.show');

Route::get('/db/migrate-seed', [DatabaseMigrationController::class, 'showPanel'])->name('db.migrate-seed.panel');
Route::post('/db/migrate-seed', [DatabaseMigrationController::class, 'runMigration'])->name('db.migrate-seed.run');

Route::get('/storage-link', [StorageLinkController::class, 'showPanel'])->name('storage.link.panel');
Route::post('/storage-link', [StorageLinkController::class, 'runLink'])->name('storage.link.run');

Route::get('/optimize-clear', [OptimizeClearController::class, 'showPanel'])->name('optimize.clear.panel');
Route::post('/optimize-clear', [OptimizeClearController::class, 'runOptimizeClear'])->name('optimize.clear.run');

Route::get('/storage-permission', [StoragePermissionController::class, 'showPanel'])->name('storage.permission.panel');
Route::post('/storage-permission', [StoragePermissionController::class, 'runPermission'])->name('storage.permission.run');
