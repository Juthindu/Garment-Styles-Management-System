<?php
namespace Modules\DailyWorkers\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\DailyWorkers\Repositories\DailyWorkersRepository;
use Modules\DailyWorkers\Repositories\DailyWorkLineRepository;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkersRepositoryInterface;
use Modules\DailyWorkers\Repositories\Interfaces\DailyWorkLineRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(DailyWorkersRepositoryInterface::class, DailyWorkersRepository::class);  
        $this->app->bind(DailyWorkLineRepositoryInterface::class, DailyWorkLineRepository::class);  

    }

    public function boot()
    {
        
    }
}