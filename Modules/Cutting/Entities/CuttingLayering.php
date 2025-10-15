<?php

namespace Modules\Cutting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CuttingLayering extends Model
{
    use HasFactory;

    protected $fillable = [
        'date', 
        'etf_no', 
        'quantity', 
        'type',
        'incentive'
    ];
    
    protected static function newFactory()
    {
        return \Modules\Cutting\Database\factories\CuttingLayeringFactory::new();
    }
}
