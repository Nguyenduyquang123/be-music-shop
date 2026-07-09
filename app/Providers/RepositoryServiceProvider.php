<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\UserRepository;
use App\Repositories\Interfaces\UserRepositoryInterface;

use App\Repositories\CategoryRepository;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

use App\Repositories\BrandRepository;
use App\Repositories\Interfaces\BrandRepositoryInterface;
use App\Repositories\ProductRepository;
use App\Repositories\Interfaces\ProductRepositoryInterface;

use App\Repositories\ProductImageRepository;
use App\Repositories\Interfaces\ProductImageRepositoryInterface;

use App\Repositories\ProductSpecificationRepository;
use App\Repositories\Interfaces\ProductSpecificationRepositoryInterface;

use App\Repositories\ProductInquiryRepository;
use App\Repositories\Interfaces\ProductInquiryInterface;

use App\Repositories\DashboardRepository;
use App\Repositories\Interfaces\DashboardRepositoryInterface;

use App\Repositories\BlogCategoryRepository;
use App\Repositories\Interfaces\BlogCategoryRepositoryInterface;

use App\Repositories\BlogRepository;
use App\Repositories\Interfaces\BlogRepositoryInterface;

use App\Repositories\ContentRepository;
use App\Repositories\BannerRepository;
use App\Repositories\SiteTextRepository;
use App\Repositories\Interfaces\ContentRepositoryInterface;
use App\Repositories\Interfaces\BannerRepositoryInterface;
use App\Repositories\Interfaces\SiteTextRepositoryInterface;


class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(
            UserRepositoryInterface::class,
            UserRepository::class
        );

        $this->app->bind(
            CategoryRepositoryInterface::class,
            CategoryRepository::class
        );
        $this->app->bind(
            BrandRepositoryInterface::class,
            BrandRepository::class
        );
        
        $this->app->bind(
            ProductRepositoryInterface::class,
            ProductRepository::class
        );

         $this->app->bind(
            ProductImageRepositoryInterface::class,
            ProductImageRepository::class
        );

        $this->app->bind(
            ProductSpecificationRepositoryInterface::class,
            ProductSpecificationRepository::class
        );
        $this->app->bind(
            ProductInquiryInterface::class,
            ProductInquiryRepository::class
        );
       $this->app->bind(
            DashboardRepositoryInterface::class,
            DashboardRepository::class
        );

        $this->app->bind(
            BlogCategoryRepositoryInterface::class,
            BlogCategoryRepository::class
        );
        $this->app->bind(
            BlogRepositoryInterface::class,
            BlogRepository::class
        );
        $this->app->bind(ContentRepositoryInterface::class, ContentRepository::class);
        $this->app->bind(BannerRepositoryInterface::class,  BannerRepository::class);
        $this->app->bind(SiteTextRepositoryInterface::class, SiteTextRepository::class);
       

    }

    public function boot(): void
    {
        //
    }
}