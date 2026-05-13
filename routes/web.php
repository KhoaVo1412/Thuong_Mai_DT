<?php

use App\Http\Controllers\Api\HanetCheckVehicelController;
use App\Http\Controllers\DashBoardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\CustommerController;
use App\Http\Controllers\LayOutController;
use App\Http\Controllers\MultipleImageController;
use App\Http\Controllers\NewCategoryController;
use App\Http\Controllers\NewController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SitemapController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;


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
// Các route công khai
// routes/web.php
Route::get('/get-attributes/{categoryId}', [LayOutController::class, 'getAttributes']);

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap.index');
Route::get('/sitemap_product.xml', [SitemapController::class, 'sitemapProduct'])->name('sitemap.product');
Route::get('/sitemap_category.xml', [SitemapController::class, 'sitemapCategory'])->name('sitemap.category');
Route::get('/sitemap_brand.xml', [SitemapController::class, 'sitemapBrand'])->name('sitemap.brand');

Route::get('/gio-hang', [CartController::class, 'gio_hang'])->name('cart');
Route::post('/add-to-cart', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/update-cart', [CartController::class, 'updateCart'])->name('cart.update');
Route::post('/remove-from-cart', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/get-mini-cart', [CartController::class, 'getMiniCart'])->name('cart.mini');
Route::post('/send-cart', [CartController::class, 'send_cart']);

// Route::get('/danh-muc/{slug}/cong-suat/{capacity}', [LayOutController::class, 'filterByCapacity'])->name('filter-capacity');
Route::get('/danh-muc/{slug}/filter', [LayOutController::class, 'filterProducts'])->name('filter-products');

Route::get('/admin/login', function () {
    return view('admin.login.login');
})->name('login');

Route::post('/user-login', [UserController::class, 'user_login']);
Route::get('/user-logout', [UserController::class, 'user_logout']);

//Layout user
Route::get('/', [LayOutController::class, 'index']);

Route::get('/chinh-sach-bao-mat', [LayOutController::class, 'csbm']);
Route::get('/chinh-sach-bao-hanh', [LayOutController::class, 'csbh']);
Route::get('/chinh-sach-doi-tra', [LayOutController::class, 'csdt']);
Route::get('/chinh-sach-van-chuyen', [LayOutController::class, 'csvc']);
Route::get('/chinh-sach-tuyen-dung', [LayOutController::class, 'cstd']);

Route::get('/san-pham/{slug}', [LayOutController::class, 'details_product'])->name('product.details');
Route::get('danh-muc/{slug}', [LayOutController::class, 'list_cate'])->name('danh-muc');
Route::get('danh-muc/{slug}/hang/{brandSlug}', [LayOutController::class, 'list_brand_prd'])->name('danh-muc-hang');
Route::get('/search', [LayOutController::class, 'search'])->name('search');
Route::get('/search-mobile', [LayOutController::class, 'search_mobile'])->name('search-mobile');
Route::get('/tin-tuc', [LayOutController::class, 'tin_tuc'])->name('tin-tuc');
Route::get('/tin-tuc/{danh_muc_tin_tuc_id}', [LayOutController::class, 'tin_tuc'])->name('tin-tuc-danh_muc_tin_tuc_id');
Route::get('/chi-tiet-tin-tuc/{id}', [LayOutController::class, 'chi_tiet_tin_tuc'])->name('chi-tiet-tin-tuc');

Route::get('/comments/{product_id}', [LayOutController::class, 'load_comments'])->name('load-comments');
Route::post('/comments/{product_id}', [LayOutController::class, 'save_comment'])->name('save_comment');

// Route::get('/dang-nhap', function () {
//     return view('layout.login.login');
// });
Route::get('/cart', function () {
    return view('layout.cart');
});

Route::group(['middleware' => ['auth']], function () {

    Route::get('/dashboard', [DashBoardController::class, 'dashboard'])->name('trang-chu');
    // Danh Mục
    Route::get('/all-category', [CategoryController::class, 'all_category'])->name('all-category');
    Route::post('/save-category', [CategoryController::class, 'save_category'])->name('save-category');
    Route::get('/edit-category/{id}', [CategoryController::class, 'edit_category'])->name('edit-category');
    Route::post('/update-category/{id}', [CategoryController::class, 'update_category'])->name('update-category');
    Route::get('/delete-category/{id}', [CategoryController::class, 'delete_category'])->name('delete-category');
    Route::post('/toggle-category-status', [CategoryController::class, 'toggleStatus'])->name('toggle-category-status');
    // Hãng
    Route::get('/all-brand', [BrandController::class, 'all_brand'])->name('all-brand');
    Route::post('/save-brand', [BrandController::class, 'save_brand'])->name('save-brand');
    Route::get('/edit-brand/{id}', [BrandController::class, 'edit_brand'])->name('edit-brand');
    Route::post('/update-brand/{id}', [BrandController::class, 'update_brand'])->name('update-brand');
    Route::get('/delete-brand/{id}', [BrandController::class, 'delete_brand'])->name('delete-brand');
    Route::post('/toggle-brand-status', [BrandController::class, 'toggleStatus'])->name('toggle-brand-status');

    // DM tin tức
    Route::get('/all-danhmuc', [NewCategoryController::class, 'all_danhmuc'])->name('all-danhmuc');
    Route::post('/save-danhmuc', [NewCategoryController::class, 'save_danhmuc'])->name('save-danhmuc');
    Route::get('/edit-danhmuc/{id}', [NewCategoryController::class, 'edit_danhmuc'])->name('edit-danhmuc');
    Route::post('/update-danhmuc/{id}', [NewCategoryController::class, 'update_danhmuc'])->name('update-danhmuc');
    Route::delete('/delete-danhmuc/{id}', [NewCategoryController::class, 'delete_danhmuc'])->name('delete-danhmuc');
    Route::post('/toggle-danhmuc-status', [NewCategoryController::class, 'toggleStatus'])->name('toggle-danhmuc-status');

    // Tin tức
    Route::get('/all-new', [NewController::class, 'all_new'])->name('all-new');
    Route::get('/add-new', [NewController::class, 'add_new'])->name('add-new');
    Route::post('/save-new', [NewController::class, 'save_new'])->name('save-new');
    Route::get('/edit-new/{id}', [NewController::class, 'edit_new'])->name('edit-new');
    Route::post('/update-new/{id}', [NewController::class, 'update_new'])->name('update-new');
    Route::get('/delete-new/{id}', [NewController::class, 'delete_new'])->name('delete-new');
    Route::post('/toggle-new-status', [NewController::class, 'toggleStatus'])->name('toggle-new-status');

    //Sản Phẩm
    Route::get('/all-product', [ProductController::class, 'all_product'])->name('all-product');
    Route::get('/all-product-off', [ProductController::class, 'all_product_off'])->name('all-product-off');
    Route::get('/loc-product', [ProductController::class, 'all_product'])->name('loc-product');
    Route::get('/add-product', [ProductController::class, 'add_product'])->name('add-product');
    Route::post('/save-product', [ProductController::class, 'save_product'])->name('save-product');
    Route::get('/delete-product/{id}', [ProductController::class, 'delete_product'])->name('delete-product');
    Route::get('/edit-product/{id}', [ProductController::class, 'edit_product'])->name('edit-product');
    Route::post('/update-product/{id}', [ProductController::class, 'update_product'])->name('update-product');
    Route::post('/toggle-product-status', [ProductController::class, 'toggleStatus'])->name('toggle-product-status');
    // Route::post('/comment/{product_id}', [ProductController::class, 'save_comment'])->name('save-comment');
    Route::get('/admin/brands/by-category', [ProductController::class, 'brandsByCategory'])
        ->name('brands.byCategory');

    //Bình Luận
    Route::get('/all-comment', [CommentController::class, 'all_comment'])->name('all-comment');
    Route::get('/delete-comment/{comment_id}', [CommentController::class, 'delete_comment'])->name('delete-comment');
    Route::post('/toggle-comment-status', [CommentController::class, 'toggleStatus'])->name('toggle-comment-status');

    //Nhiều Ảnh
    Route::get('multiple-image/{product_id}', [MultipleImageController::class, 'multiple_image'])->name('multiple_image.product');
    Route::post('multiple-image/{product_id}', [MultipleImageController::class, 'store'])->name('store.multiple');
    Route::get('delete-multiple-image/{id_img}', [MultipleImageController::class, 'delete'])->name('delete.multiple');

    //Khach Hang
    Route::get('/all-custommer', [CustommerController::class, 'all_custommer'])->name('all-custommer');
    Route::post('/save-custommer', [CustommerController::class, 'save_custommer'])->name('save-custommer');
    Route::get('/edit-custommer/{id}', [CustommerController::class, 'edit_custommer'])->name('edit-custommer');
    Route::post('/update-custommer/{id}', [CustommerController::class, 'update_custommer'])->name('update-custommer');
    Route::get('/delete-custommer/{id}', [CustommerController::class, 'delete_custommer'])->name('delete-custommer');
    Route::post('/toggle-custommer-status', [CustommerController::class, 'toggleStatus'])->name('toggle-custommer-status');
});

// Route::group(['middleware' => ['isAdmin']], function () {
//     // Route::prefix('permissions')->group(function () {

//     Route::get('all-permissions', [PermissionController::class, 'all_permissions'])->name('all.permissions');
//     Route::post('add-permissions', [PermissionController::class, 'store'])->name('store.permissions');
//     Route::get('edit-permissions/{permission}', [PermissionController::class, 'show'])->name('show.permissions');
//     Route::post('edit-permissions/{permission}', [PermissionController::class, 'update'])->name('edit.permissions');
//     Route::delete('delete-permissions/{permission}', [PermissionController::class, 'delete'])->name('delete.permissions');
//     // });
//     // Route::prefix('roles')->group(function () {

//     Route::get('all-roles', [RoleController::class, 'all_roles'])->name('all.roles');
//     Route::post('add-roles', [RoleController::class, 'store'])->name('store.roles');
//     Route::get('edit-roles/{role}', [RoleController::class, 'show'])->name('show.roles');
//     Route::post('edit-roles/{role}', [RoleController::class, 'update'])->name('edit.roles');
//     Route::delete('delete-roles/{role}', [RoleController::class, 'delete'])->name('delete.roles');

//     Route::get('give-permission/{role}', [RoleController::class, 'addPermissionToRole']);
//     Route::post('give-permission/{role}', [RoleController::class, 'postPermissionToRole']);
//     // });
//     // Route::prefix('users')->group(function () {

//     Route::get('all-users', [UserController::class, 'all_users'])->name('all.users');
//     Route::post('add-users', [UserController::class, 'store'])->name('store.users');
//     Route::get('edit-users/{users}', [UserController::class, 'show'])->name('show.users');
//     Route::post('edit-users/{users}', [UserController::class, 'update'])->name('edit.users');
//     Route::delete('delete-users/{users}', [UserController::class, 'delete'])->name('delete.users');
//     Route::get('filter-selects', [UserController::class, 'all_users'])->name('filter.users');
//     // });
// });

Route::get('/clear-cache', function () {
    Artisan::call('cache:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('view:clear');
    Artisan::call('permission:cache-reset');

    return "Cache cleared successfully!";
});
