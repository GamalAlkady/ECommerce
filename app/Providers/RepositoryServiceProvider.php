<?php

namespace App\Providers;


use App\Http\Resources\CategoryResource;
use App\Models\Category;
use App\Repositories\Banner\BannerRepository;
use App\Repositories\Banner\IBannerRepository;
use App\Repositories\Brand\BrandRepository;
use App\Repositories\Brand\IBrandRepository;
use App\Repositories\Category\CategoryRepository;
use App\Repositories\Category\ICategoryRepository;
use App\Repositories\Country\CountryRepository;
use App\Repositories\Country\ICountryRepository;
use App\Repositories\Currency\CurrencyRepository;
use App\Repositories\Currency\ICurrencyRepository;
use App\Repositories\Post\IPostRepository;
use App\Repositories\Post\PostRepository;
use App\Repositories\Product\IProductRepository;
use App\Repositories\Product\ProductRepository;
use App\Repositories\User\IUserRepository;
use App\Repositories\User\UserRepository;
use App\Repositories\Whatsapp\IWhatsappRepository;
use App\Repositories\Whatsapp\WhatsappRepository;
use App\Repositories\WhatsappMapping\IWhatsappMappingRepository;
use App\Repositories\WhatsappMapping\WhatsappMappingRepository;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(IBannerRepository::class,BannerRepository::class);
        $this->app->bind(IUserRepository::class,UserRepository::class);
        $this->app->bind(ICategoryRepository::class,function (Application $app){
            return new CategoryRepository($app->make(Category::class));
        });
        $this->app->singleton(IProductRepository::class,ProductRepository::class);
        $this->app->bind(IBrandRepository::class,BrandRepository::class);
        $this->app->bind(IPostRepository::class,PostRepository::class);
        $this->app->singleton(ICurrencyRepository::class,CurrencyRepository::class);
        $this->app->singleton(ICountryRepository::class,CountryRepository::class);
        $this->app->singleton(IWhatsappRepository::class,WhatsappRepository::class);
        $this->app->bind(IWhatsappMappingRepository::class,WhatsappMappingRepository::class);
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
