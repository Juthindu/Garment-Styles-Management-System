<?php
namespace Modules\Style\Providers;

use Illuminate\Support\ServiceProvider;
use Modules\Style\Repositories\Interfaces\StyleRepositoryInterface;
use Modules\Style\Repositories\StyleRepository;

class RepositoryServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->bind(StyleRepositoryInterface::class, StyleRepository::class);  

    }

    public function boot()
    {
        
    }
}