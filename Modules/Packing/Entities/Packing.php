<?php

namespace Modules\Packing\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Packing extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'date',
        'quantity',
        'incentive'
    ];
    
    // public function packingEmployee()
    // {
    //     return $this->hasMany(Packing::class);
    // }
    public function packingEmployees()
    {
        return $this->hasMany(PackingEmployee::class, 'packing_id');
    }

    

    protected static function newFactory()
    {
        return \Modules\Packing\Database\factories\PackingFactory::new();
    }
}
