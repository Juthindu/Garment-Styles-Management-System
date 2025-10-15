<?php
namespace Modules\Efficiency\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Efficiency\Repositories\EfficiencyRepository;
use Modules\Efficiency\Repositories\Interfaces\EfficiencyRepositoryInterface;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(EfficiencyRepositoryInterface::class, EfficiencyRepository::class);  

    }

    public function boot()
    {
        
    }
}