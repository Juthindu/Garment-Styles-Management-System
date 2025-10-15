<?php
namespace Modules\WorkingLine\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\WorkingLine\Repositories\Interfaces\WorkingLineRepositoryInterface;
use Modules\WorkingLine\Repositories\WorkingLineRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(WorkingLineRepositoryInterface::class, WorkingLineRepository::class);  

    }

    public function boot()
    {
        
    }
}