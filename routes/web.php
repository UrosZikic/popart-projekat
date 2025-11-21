<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/create-categories', [CategoryController::class, 'create_default'])->name('admin.create.category');

// Products / Users
Route::get(
    '/products',
    [ProductCategoryController::class, 'display_products_user']
)->name('products.manager');
Route::get('products/create-product', [ProductCategoryController::class, 'create_product_feature'])->name('product.form');
Route::post('products/handle-product', [ProductController::class, 'handle_product'])->name('product.create');
Route::post('products/delete-product/{id}', [ProductController::class, 'delete_product'])->name('product.delete');

Route::post('products/edit-product/{id}', [ProductController::class, 'edit_product'])->name('product.edit');
Route::get('products/edit-product/{id}', function ($id) {
    return redirect('/products');
});
Route::post('products/edit-product/execute/{id}', [ProductController::class, 'execute_edit_product'])->name('product.edit.execute');

// Admin
Route::get("/admin", [UserController::class, 'admin_page'])->name('admin.page');
// user manager
Route::get('/admin/user-manager', [UserController::class, 'admin_user_manager'])->name('admin.user.manager');
Route::get('/admin/user-manager/delete-user/{id}', [UserController::class, 'admin_user_delete'])->name('admin.user.delete');
Route::post('/admin/user-manager/find-user', [UserController::class, 'admin_user_find'])->name('admin.user.find');
// product manager
Route::get('/admin/product-manager', [ProductController::class, 'admin_product_manager'])->name('admin.product.manager');
Route::post('/admin/product-manager/find-user', [ProductController::class, 'admin_user_product_find'])->name('admin.user.product.find');
Route::get('/admin/product-manager/{id}/products', [ProductController::class, 'admin_user_product'])->name('admin.user.product');
Route::get('/admin/product-manager/{id}/products/delete', [ProductController::class, 'admin_user_product_delete'])->name('admin.user.product.delete');
// category manager
Route::get('/admin/category-manager', [CategoryController::class, 'admin_category_manager'])->name('admin.category.manager');
Route::get('/admin/category-manager/create', [CategoryController::class, 'admin_category_create'])->name('admin.category.create');
Route::post('/admin/category-manager/create/category', [CategoryController::class, 'admin_category_create_category'])->name('admin.category.create.category');
Route::get('/admin/category-manager/edit', [CategoryController::class, 'admin_category_edit'])->name('admin.category.edit');
Route::get('/admin/category-manager/edit/rename/{category}', [CategoryController::class, 'admin_category_edit_rename'])->name('admin.category.edit.rename');
Route::post('/admin/category-manager/edit/rename/{category}', [CategoryController::class, 'admin_category_edit_rename_execute'])->name('admin.category.edit.rename.execute');
Route::get('/admin/category-manager/edit/delete/{category}', [CategoryController::class, 'admin_category_edit_delete'])->name('admin.category.edit.delete');



// front page
Route::get('/', [ProductCategoryController::class, 'display_products_home']);
Route::get('/home', [ProductCategoryController::class, 'display_products_home'])->name('home');
Route::get('/home/category/{category}', [ProductCategoryController::class, 'display_products_category'])->name('home.category');
// single product page
Route::get('/product/{id}', [ProductCategoryController::class, 'get_product'])->name('product.single');
// search for product
Route::post('home/products', [ProductCategoryController::class, 'home_products_search'])->name('home.products.search');
// filter
Route::get("/home/sort/{filter}", [ProductCategoryController::class, 'home_sort'])->name('home.sort');



Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
