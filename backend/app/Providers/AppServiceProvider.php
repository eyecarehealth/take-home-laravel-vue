<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

use App\Repositories\Contracts\IExamRepository;
use App\Repositories\ExamRepository;
use App\Repositories\Contracts\IPackageRepository;
use App\Repositories\PackageRepository;
use App\UnitOfWork\UnitOfWork;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(UnitOfWork::class);

        $this->app->bind(IExamRepository::class, function ($app) {
            return new ExamRepository(
                $app->make(\App\Models\Exam::class),
                $app->make(UnitOfWork::class)
            );
        });

        $this->app->bind(IPackageRepository::class, function ($app) {
            return new PackageRepository(
                $app->make(\App\Models\Package::class),
                $app->make(UnitOfWork::class)
            );
        });
    }

    public function boot(): void {}
}
