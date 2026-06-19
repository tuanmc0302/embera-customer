<?php

use App\Presentation\Http\Controllers\Backend\About\AboutPageController;
use App\Presentation\Http\Controllers\Backend\Auth\LoginController;
use App\Presentation\Http\Controllers\Backend\Auth\LogoutController;
use App\Presentation\Http\Controllers\Backend\Auth\ShowLoginController;
use App\Presentation\Http\Controllers\Backend\DashboardController;
use App\Presentation\Http\Controllers\Backend\Faq\FaqController;
use App\Presentation\Http\Controllers\Backend\Guide\GuideController;
use App\Presentation\Http\Controllers\Backend\HomeWidget\HomeWidgetController;
use App\Presentation\Http\Controllers\Backend\Management\CreateRoleController;
use App\Presentation\Http\Controllers\Backend\Management\CreateUserController;
use App\Presentation\Http\Controllers\Backend\Management\DestroyRoleController;
use App\Presentation\Http\Controllers\Backend\Management\DestroyUserController;
use App\Presentation\Http\Controllers\Backend\Management\EditRoleController;
use App\Presentation\Http\Controllers\Backend\Management\EditUserController;
use App\Presentation\Http\Controllers\Backend\Management\RoleManagementController;
use App\Presentation\Http\Controllers\Backend\Management\ShopController;
use App\Presentation\Http\Controllers\Backend\Management\StoreRoleController;
use App\Presentation\Http\Controllers\Backend\Management\StoreUserController;
use App\Presentation\Http\Controllers\Backend\Management\UpdateRoleController;
use App\Presentation\Http\Controllers\Backend\Management\UpdateUserController;
use App\Presentation\Http\Controllers\Backend\Management\UserManagementController;
use App\Presentation\Http\Controllers\Backend\News\NewsArticleController;
use App\Presentation\Http\Controllers\Backend\News\NewsCategoryController;
use App\Presentation\Http\Controllers\Backend\Product\ProductController;
use App\Presentation\Http\Controllers\Backend\Security\DisableTwoFactorController;
use App\Presentation\Http\Controllers\Backend\Security\EnableTwoFactorController;
use App\Presentation\Http\Controllers\Backend\Security\ShowTwoFactorChallengeController;
use App\Presentation\Http\Controllers\Backend\Security\ShowTwoFactorSettingsController;
use App\Presentation\Http\Controllers\Backend\Security\VerifyTwoFactorChallengeController;
use App\Presentation\Http\Controllers\Backend\Seo\SeoController;
use App\Presentation\Http\Controllers\Backend\Setting\SiteSettingController;
use App\Presentation\Http\Controllers\Backend\Traffic\TrafficController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/', ShowLoginController::class)->name('login');
        Route::post('/login', LoginController::class)->name('login.attempt');
    });

    Route::middleware('auth')->group(function () {
        Route::get('/two-factor/challenge', ShowTwoFactorChallengeController::class)->name('two-factor.challenge');
        Route::post('/two-factor/challenge', VerifyTwoFactorChallengeController::class)->name('two-factor.verify');

        Route::get('/security/two-factor', ShowTwoFactorSettingsController::class)
            ->middleware('admin.twofactor')
            ->name('two-factor.settings');
        Route::post('/security/two-factor/enable', EnableTwoFactorController::class)
            ->middleware('admin.twofactor')
            ->name('two-factor.enable');
        Route::post('/security/two-factor/disable', DisableTwoFactorController::class)
            ->middleware('admin.twofactor')
            ->name('two-factor.disable');

        Route::middleware('admin.twofactor')->group(function () {
            Route::get('/dashboard', DashboardController::class)
                ->middleware('permission:admin.dashboard.view')
                ->name('dashboard');

            Route::get('/users', UserManagementController::class)
                ->middleware('permission:admin.users.view')
                ->name('users.index');
            Route::get('/users/create', CreateUserController::class)
                ->middleware('permission:admin.users.create')
                ->name('users.create');
            Route::post('/users', StoreUserController::class)
                ->middleware('permission:admin.users.create')
                ->name('users.store');
            Route::get('/users/{user}/edit', EditUserController::class)
                ->middleware('permission:admin.users.edit')
                ->name('users.edit');
            Route::put('/users/{user}', UpdateUserController::class)
                ->middleware('permission:admin.users.edit')
                ->name('users.update');
            Route::delete('/users/{user}', DestroyUserController::class)
                ->middleware('permission:admin.users.delete')
                ->name('users.destroy');

            Route::controller(ShopController::class)
                ->middleware('permission:admin.shops.view')
                ->group(function () {
                    Route::get('/shops', 'index')->name('shops.index');
                });
            Route::controller(ShopController::class)
                ->middleware('permission:admin.shops.create')
                ->group(function () {
                    Route::get('/shops/create', 'create')->name('shops.create');
                    Route::post('/shops', 'store')->name('shops.store');
                });
            Route::controller(ShopController::class)
                ->middleware('permission:admin.shops.edit')
                ->group(function () {
                    Route::get('/shops/{shop}/edit', 'edit')->name('shops.edit');
                    Route::put('/shops/{shop}', 'update')->name('shops.update');
                    Route::post('/shops/sync', 'sync')->name('shops.sync');
                });
            Route::delete('/shops/{shop}', [ShopController::class, 'destroy'])
                ->middleware('permission:admin.shops.delete')
                ->name('shops.destroy');

            Route::get('/about-page', [AboutPageController::class, 'edit'])
                ->middleware('permission:admin.about.manage')
                ->name('about.edit');
            Route::put('/about-page', [AboutPageController::class, 'update'])
                ->middleware('permission:admin.about.manage')
                ->name('about.update');

            Route::get('/home-widgets', [HomeWidgetController::class, 'edit'])
                ->middleware('permission:admin.home-widgets.manage')
                ->name('home-widgets.edit');
            Route::put('/home-widgets', [HomeWidgetController::class, 'update'])
                ->middleware('permission:admin.home-widgets.manage')
                ->name('home-widgets.update');

            Route::controller(FaqController::class)
                ->middleware('permission:admin.faq.manage')
                ->group(function () {
                    Route::get('/faq', 'index')->name('faq.index');
                    Route::get('/faq/create', 'create')->name('faq.create');
                    Route::post('/faq', 'store')->name('faq.store');
                    Route::get('/faq/{faq}/edit', 'edit')->name('faq.edit');
                    Route::put('/faq/{faq}', 'update')->name('faq.update');
                    Route::delete('/faq/{faq}', 'destroy')->name('faq.destroy');
                });

            Route::controller(GuideController::class)
                ->middleware('permission:admin.guides.view')
                ->group(function () {
                    Route::get('/guides', 'index')->name('guides.index');
                });
            Route::controller(GuideController::class)
                ->middleware('permission:admin.guides.create')
                ->group(function () {
                    Route::get('/guides/create', 'create')->name('guides.create');
                    Route::post('/guides', 'store')->name('guides.store');
                });
            Route::controller(GuideController::class)
                ->middleware('permission:admin.guides.edit')
                ->group(function () {
                    Route::get('/guides/{guide}/edit', 'edit')->name('guides.edit');
                    Route::put('/guides/{guide}', 'update')->name('guides.update');
                });
            Route::delete('/guides/{guide}', [GuideController::class, 'destroy'])
                ->middleware('permission:admin.guides.delete')
                ->name('guides.destroy');

            Route::controller(ProductController::class)
                ->middleware('permission:admin.products.view')
                ->group(function () {
                    Route::get('/products', 'index')->name('products.index');
                });
            Route::controller(ProductController::class)
                ->middleware('permission:admin.products.create')
                ->group(function () {
                    Route::get('/products/create', 'create')->name('products.create');
                    Route::post('/products', 'store')->name('products.store');
                });
            Route::controller(ProductController::class)
                ->middleware('permission:admin.products.edit')
                ->group(function () {
                    Route::get('/products/{product}/edit', 'edit')->name('products.edit');
                    Route::put('/products/{product}', 'update')->name('products.update');
                });
            Route::delete('/products/{product}', [ProductController::class, 'destroy'])
                ->middleware('permission:admin.products.delete')
                ->name('products.destroy');

            Route::controller(NewsArticleController::class)
                ->middleware('permission:admin.news.view')
                ->group(function () {
                    Route::get('/news', 'index')->name('news.index');
                });
            Route::controller(NewsArticleController::class)
                ->middleware('permission:admin.news.create')
                ->group(function () {
                    Route::get('/news/create', 'create')->name('news.create');
                    Route::post('/news', 'store')->name('news.store');
                    Route::post('/news/upload-image', 'uploadImage')->name('news.upload-image');
                });
            Route::controller(NewsArticleController::class)
                ->middleware('permission:admin.news.edit')
                ->group(function () {
                    Route::get('/news/{article}/edit', 'edit')->name('news.edit');
                    Route::put('/news/{article}', 'update')->name('news.update');
                    Route::patch('/news/{article}/order', 'updateOrder')->name('news.update-order');
                });
            Route::delete('/news/{article}', [NewsArticleController::class, 'destroy'])
                ->middleware('permission:admin.news.delete')
                ->name('news.destroy');

            Route::controller(NewsCategoryController::class)
                ->middleware('permission:admin.news-categories.view')
                ->group(function () {
                    Route::get('/news-categories', 'index')->name('news-categories.index');
                });
            Route::controller(NewsCategoryController::class)
                ->middleware('permission:admin.news-categories.create')
                ->group(function () {
                    Route::get('/news-categories/create', 'create')->name('news-categories.create');
                    Route::post('/news-categories', 'store')->name('news-categories.store');
                });
            Route::controller(NewsCategoryController::class)
                ->middleware('permission:admin.news-categories.edit')
                ->group(function () {
                    Route::get('/news-categories/{category}/edit', 'edit')->name('news-categories.edit');
                    Route::put('/news-categories/{category}', 'update')->name('news-categories.update');
                });
            Route::delete('/news-categories/{category}', [NewsCategoryController::class, 'destroy'])
                ->middleware('permission:admin.news-categories.delete')
                ->name('news-categories.destroy');

            Route::get('/roles', RoleManagementController::class)
                ->middleware('permission:admin.roles.view')
                ->name('roles.index');
            Route::get('/roles/create', CreateRoleController::class)
                ->middleware('permission:admin.roles.create')
                ->name('roles.create');
            Route::post('/roles', StoreRoleController::class)
                ->middleware('permission:admin.roles.create')
                ->name('roles.store');
            Route::get('/roles/{role}/edit', EditRoleController::class)
                ->middleware('permission:admin.roles.create')
                ->name('roles.edit');
            Route::put('/roles/{role}', UpdateRoleController::class)
                ->middleware('permission:admin.roles.create')
                ->name('roles.update');
            Route::delete('/roles/{role}', DestroyRoleController::class)
                ->middleware('permission:admin.roles.delete')
                ->name('roles.destroy');

            Route::get('/seo', [SeoController::class, 'index'])
                ->middleware('permission:admin.seo.manage')
                ->name('seo.index');
            Route::put('/seo', [SeoController::class, 'update'])
                ->middleware('permission:admin.seo.manage')
                ->name('seo.update');

            Route::get('/settings', [SiteSettingController::class, 'index'])
                ->middleware('permission:admin.settings.manage')
                ->name('settings.index');
            Route::put('/settings', [SiteSettingController::class, 'update'])
                ->middleware('permission:admin.settings.manage')
                ->name('settings.update');

            Route::get('/traffic', TrafficController::class)
                ->middleware('permission:admin.traffic.view')
                ->name('traffic.index');
        });

        Route::post('/logout', LogoutController::class)->name('logout');
    });
});
