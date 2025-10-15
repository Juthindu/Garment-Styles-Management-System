<?php

namespace Modules\Cutting\Repositories;

use App\Traits\ApiCrudTrait;
use Illuminate\Support\Facades\Schema;
use Modules\Cutting\Entities\CuttingNumbering;
use Modules\Cutting\Repositories\Interfaces\CuttingNumberingRepositoryInterface;

class CuttingNumberingRepository implements CuttingNumberingRepositoryInterface
{
    use ApiCrudTrait;

    protected $model;

    public function __construct(CuttingNumbering $cuttingNumbering)
    {
        $this->model = $cuttingNumbering;
    }
    
}






