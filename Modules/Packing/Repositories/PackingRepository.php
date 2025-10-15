<?php

namespace Modules\Packing\Repositories;

use App\Traits\ApiCrudTrait;
use Modules\Packing\Entities\Packing;
use Illuminate\Support\Facades\Schema;
use Modules\Packing\Repositories\Interfaces\PackingRepositoryInterface;

class PackingRepository implements PackingRepositoryInterface
{
    use ApiCrudTrait;

    protected $model;

    public function __construct(Packing $packing)
    {
        $this->model = $packing;
    }

    public function find($id)
    {
        return $this->model->with('packingEmployees')->find($id);
    }


    
}






