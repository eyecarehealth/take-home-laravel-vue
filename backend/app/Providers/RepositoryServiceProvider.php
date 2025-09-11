<?php

namespace App\Providers;

use App\Repositories\ExamRepository;
use App\Repositories\ExamRepositoryInterface;
use App\Repositories\PackageRepository;
use App\Repositories\PackageRepositoryInterface;
use Illuminate\Support\ServiceProvider;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(ExamRepositoryInterface::class, ExamRepository::class);
        $this->app->bind(PackageRepositoryInterface::class, PackageRepository::class);
    }

    public function boot(): void
    {
        //
    }
}