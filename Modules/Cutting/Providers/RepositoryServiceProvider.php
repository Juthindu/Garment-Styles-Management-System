<?php
namespace Modules\Cutting\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Cutting\Repositories\CuttingLayeringRepository;
use Modules\Cutting\Repositories\CuttingNumberingRepository;
use Modules\Cutting\Repositories\Interfaces\CuttingLayeringRepositoryInterface;
use Modules\Cutting\Repositories\Interfaces\CuttingNumberingRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(CuttingNumberingRepositoryInterface::class, CuttingNumberingRepository::class);  
        $this->app->bind(CuttingLayeringRepositoryInterface::class, CuttingLayeringRepository::class);  

    }

    public function boot()
    {
        
    }
}