<?php

namespace Modules\Cutting\Repositories;

use App\Traits\ApiCrudTrait;
use Illuminate\Support\Facades\Schema;
use Modules\Cutting\Entities\CuttingLayering;
use Modules\Cutting\Repositories\Interfaces\CuttingLayeringRepositoryInterface;

class CuttingLayeringRepository implements CuttingLayeringRepositoryInterface
{
    use ApiCrudTrait;

    protected $model;

    public function __construct(CuttingLayering $cuttingLayering)
    {
        $this->model = $cuttingLayering;
    }
    
}






