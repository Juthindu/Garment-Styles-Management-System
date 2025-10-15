<?php

namespace Modules\Cutting\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class CuttingNumbering extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'etf_no',
        'quantity',
        'incentive'
    ];
    
    protected static function newFactory()
    {
        return \Modules\Cutting\Database\factories\CuttingNumberingFactory::new();
    }
}
