<?php

namespace Modules\Packing\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Employee\Entities\Employee;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PackingEmployee extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'packing_id',
        'etf_no'
    ];
    
    // public function packing()
    // {
    //     return $this->belongsTo(Packing::class, 'packing_id');
    // }
    public function packing()
    {
        return $this->belongsTo(Packing::class, 'packing_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'etf_no');
    }

    protected static function newFactory()
    {
        return \Modules\Packing\Database\factories\PackingEmployeeFactory::new();
    }
}
