<?php

namespace Modules\Employee\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\Efficiency\Entities\Efficiency;
use Modules\Packing\Entities\PackingEmployee;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'position',
        'phone_number',
        'address',
        'nic',
        'birthday',
        'status',
        'email'
    ];
    
    protected static function newFactory()
    {
        return \Modules\Employee\Database\factories\EmployeeFactory::new();
    }

    public function dailyWorkers()
    {
        return $this->hasMany(DailyWorkers::class);
    }

    public function efficiency()
    {
        return $this->hasMany(Efficiency::class);
    }

    public function packingEmployee()
    {
        return $this->hasMany(PackingEmployee::class);
    }

}
