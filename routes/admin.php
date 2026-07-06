<?php


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\NotificationController;

// CACHE CLEAR ROUTE
Route::get('cache-clear', function () {
    Artisan::call('optimize:clear');
    request()->session()->flash('success', 'Successfully cache cleared.');
    return redirect()->back();
})->name('cache.clear');

// STORAGE LINKED ROUTE
Route::get('storage-link', [AdminController::class, 'storageLink'])->name('storage.link');


// Backend section start
Route::prefix('/admin')->group(function (){
    Auth::routes(['register' => false]);
});
Route::group(['prefix' => '/admin', 'middleware' => ['auth', 'admin']], function () {
    // Switch language
    Route::get('language/{locale}', function ($locale) {
        app()->setLocale($locale);
        session()->put('locale', $locale);

        return redirect()->back();
    });

    Route::get('/', [AdminController::class, 'index'])->name('admin');
    Route::get('/file-manager', function () {
        return view('backend.layouts.file-manager');
    })->name('file-manager');
    // user route
    Route::resource('users', 'UsersController');
    // Banner
    Route::resource('banner', 'BannerController');
    // Brand
    Route::resource('brand', 'BrandController');
    // Profile
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin-profile');
    Route::post('/profile/{id}', [AdminController::class, 'profileUpdate'])->name('profile-update');
    // Category
    Route::resource('/category', 'CategoryController');
    // Product
    Route::resource('/product', 'ProductController');
    // Ajax for sub category
    Route::post('/category/{id}/child', 'CategoryController@getChildByParent');
    // POST category
    Route::resource('/post-category', 'PostCategoryController');
    // Post tag
    Route::resource('/post-tag', 'PostTagController');
    // Post
    Route::resource('/post', 'PostController');
    // Message
    Route::resource('/message', 'MessageController');
    Route::get('/message/five', [MessageController::class, 'messageFive'])->name('messages.five');

    // Order
    Route::resource('/order', 'OrderController');
    // Shipping
    Route::resource('/shipping', 'ShippingController');
    // Coupon
    Route::resource('/coupon', 'CouponController');
    // Settings
    Route::get('settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('setting/update', [AdminController::class, 'settingsUpdate'])->name('settings.update');
    // Currencies
    Route::resource('/currencies', 'CurrencyController');

    // Notification
    Route::get('/notification/{id}', [NotificationController::class, 'show'])->name('admin.notification');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('all.notification');
    Route::delete('/notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');
    // Password Change
    Route::get('change-password', [AdminController::class, 'changePassword'])->name('change.password.form');
    Route::post('change-password', [AdminController::class, 'changPasswordStore'])->name('change.password');

    // WhatsApp Templates
    Route::name('whatsapp')->prefix('whatsapp')->group(function (){
        Route::get('/',[\App\Http\Controllers\WhatsappTemplateController::class,'index'])->name('.index');
        Route::get('/refresh',[\App\Http\Controllers\WhatsappTemplateController::class,'refresh'])->name('.refresh');
        Route::get('/add/{id?}',[\App\Http\Controllers\WhatsappTemplateController::class,'create'])->name('.create');
        Route::get('/edit/{id?}',[\App\Http\Controllers\WhatsappTemplateController::class,'create'])->name('.edit');
        Route::post('/add/{mapping?}',[\App\Http\Controllers\WhatsappTemplateController::class,'store'])->name('.store');
        Route::post('/template_map',[\App\Http\Controllers\WhatsappTemplateController::class,'ajaxTemplateMapping'])->name('.template_map');
        Route::get('/template_map',[\App\Http\Controllers\WhatsappTemplateController::class,'indexTemplatesMapping'])->name('.mapping');
        Route::delete('/delete',[\App\Http\Controllers\WhatsappTemplateController::class,'destroy'])->name('.destroy');
    });
});

