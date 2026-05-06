<?php

declare(strict_types=1);

namespace App\Providers;

use App\Repositories\AdminRepository;
use App\Repositories\AgencyRepository;
use App\Repositories\ArticleRepository;
use App\Repositories\LeadRepository;
use App\Repositories\SettingRepository;
use Illuminate\Support\ServiceProvider;

final class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(AgencyRepository::class);
        $this->app->singleton(AdminRepository::class);
        $this->app->singleton(ArticleRepository::class);
        $this->app->singleton(LeadRepository::class);
        $this->app->singleton(SettingRepository::class);
    }
}
