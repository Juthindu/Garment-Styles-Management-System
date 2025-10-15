<?php
namespace Modules\Line\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Line\Repositories\Interfaces\LineRepositoryInterface;
use Modules\Line\Repositories\LineRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(LineRepositoryInterface::class, LineRepository::class);  

    }

    public function boot()
    {
        
    }
}