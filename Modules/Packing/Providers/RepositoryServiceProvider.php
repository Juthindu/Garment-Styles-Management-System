<?php
namespace Modules\Packing\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Packing\Repositories\Interfaces\PackingEmployeeRepositoryInterface;
use Modules\Packing\Repositories\Interfaces\PackingRepositoryInterface;
use Modules\Packing\Repositories\PackingEmployeeRepository;
use Modules\Packing\Repositories\PackingRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(PackingRepositoryInterface::class, PackingRepository::class);  
        $this->app->bind(PackingEmployeeRepositoryInterface::class, PackingEmployeeRepository::class);  

    }

    public function boot()
    {
        
    }
}