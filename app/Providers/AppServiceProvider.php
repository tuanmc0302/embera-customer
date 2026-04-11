<?php

namespace App\Providers;

use App\Domain\Auth\Contracts\BackendAuthenticatorInterface;
use App\Domain\About\Contracts\AboutPageSettingRepositoryInterface;
use App\Domain\Faq\Contracts\FaqRepositoryInterface;
use App\Domain\Guide\Contracts\GuideImageStorageInterface;
use App\Domain\Guide\Contracts\GuideRepositoryInterface;
use App\Domain\HomeWidget\Contracts\HomeWidgetRepositoryInterface;
use App\Domain\Map\Contracts\ShopMapRepositoryInterface;
use App\Domain\News\Contracts\NewsArticleRepositoryInterface;
use App\Domain\News\Contracts\NewsCategoryRepositoryInterface;
use App\Domain\News\Contracts\NewsEditorImageStorageInterface;
use App\Domain\News\Contracts\NewsThumbnailStorageInterface;
use App\Domain\Product\Contracts\ProductImageStorageInterface;
use App\Domain\Product\Contracts\ProductRepositoryInterface;
use App\Domain\Setting\Contracts\SettingAssetStorageInterface;
use App\Domain\Setting\Contracts\SiteSettingRepositoryInterface;
use App\Domain\Seo\Contracts\SeoSettingRepositoryInterface;
use App\Domain\Shop\Contracts\ShopRepositoryInterface;
use App\Domain\System\Contracts\SystemStatusRepositoryInterface;
use App\Infrastructure\Auth\LaravelBackendAuthenticator;
use App\Infrastructure\Persistence\About\EloquentAboutPageSettingRepository;
use App\Infrastructure\Persistence\Faq\EloquentFaqRepository;
use App\Infrastructure\Persistence\Guide\EloquentGuideRepository;
use App\Infrastructure\Persistence\Guide\LocalGuideImageStorage;
use App\Infrastructure\Persistence\HomeWidget\EloquentHomeWidgetRepository;
use App\Infrastructure\Persistence\Map\WordPressShopMapRepository;
use App\Infrastructure\Persistence\News\EloquentNewsArticleRepository;
use App\Infrastructure\Persistence\News\EloquentNewsCategoryRepository;
use App\Infrastructure\Persistence\News\LocalNewsEditorImageStorage;
use App\Infrastructure\Persistence\News\LocalNewsThumbnailStorage;
use App\Infrastructure\Persistence\Product\EloquentProductRepository;
use App\Infrastructure\Persistence\Product\LocalProductImageStorage;
use App\Infrastructure\Persistence\Setting\EloquentSiteSettingRepository;
use App\Infrastructure\Persistence\Setting\LocalSettingAssetStorage;
use App\Infrastructure\Persistence\Seo\EloquentSeoSettingRepository;
use App\Infrastructure\Persistence\Shop\EloquentShopRepository;
use App\Infrastructure\Persistence\System\LaravelSystemStatusRepository;
use App\Support\SiteSettingsManager;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(BackendAuthenticatorInterface::class, LaravelBackendAuthenticator::class);
        $this->app->bind(AboutPageSettingRepositoryInterface::class, EloquentAboutPageSettingRepository::class);
        $this->app->bind(FaqRepositoryInterface::class, EloquentFaqRepository::class);
        $this->app->bind(GuideRepositoryInterface::class, EloquentGuideRepository::class);
        $this->app->bind(GuideImageStorageInterface::class, LocalGuideImageStorage::class);
        $this->app->bind(HomeWidgetRepositoryInterface::class, EloquentHomeWidgetRepository::class);
        $this->app->bind(ShopMapRepositoryInterface::class, WordPressShopMapRepository::class);
        $this->app->bind(NewsArticleRepositoryInterface::class, EloquentNewsArticleRepository::class);
        $this->app->bind(NewsCategoryRepositoryInterface::class, EloquentNewsCategoryRepository::class);
        $this->app->bind(NewsEditorImageStorageInterface::class, LocalNewsEditorImageStorage::class);
        $this->app->bind(NewsThumbnailStorageInterface::class, LocalNewsThumbnailStorage::class);
        $this->app->bind(ProductRepositoryInterface::class, EloquentProductRepository::class);
        $this->app->bind(ProductImageStorageInterface::class, LocalProductImageStorage::class);
        $this->app->bind(SiteSettingRepositoryInterface::class, EloquentSiteSettingRepository::class);
        $this->app->bind(SettingAssetStorageInterface::class, LocalSettingAssetStorage::class);
        $this->app->bind(ShopRepositoryInterface::class, EloquentShopRepository::class);
        $this->app->bind(SeoSettingRepositoryInterface::class, EloquentSeoSettingRepository::class);
        $this->app->bind(SystemStatusRepositoryInterface::class, LaravelSystemStatusRepository::class);
        $this->app->singleton(SiteSettingsManager::class, fn ($app) => new SiteSettingsManager($app->make(SiteSettingRepositoryInterface::class)));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        require_once app_path('Support/helpers.php');
    }
}
