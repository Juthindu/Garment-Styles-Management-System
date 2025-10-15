<?php

namespace Modules\Packing\Repositories;

use App\Traits\ApiCrudTrait;
use Illuminate\Support\Facades\Schema;
use Modules\Packing\Entities\PackingEmployee;
use Modules\Packing\Repositories\Interfaces\PackingEmployeeRepositoryInterface;

class PackingEmployeeRepository implements PackingEmployeeRepositoryInterface
{
    use ApiCrudTrait;

    protected $model;

    public function __construct(PackingEmployee $packingEmployee)
    {
        $this->model = $packingEmployee;
    }

    
}






