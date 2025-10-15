<?php

namespace Modules\Style\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Efficiency\Entities\Efficiency;
use Modules\WorkingLine\Entities\WorkingLine;

class Style extends Model
{
    use HasFactory;

    protected $fillable = [
        'style_number',
        'name',
        'customer',
        'target_date',
        'start_date',
        'total_quantity',
        'complete_quantity',
        'description',
        'status'

    ];
    
    protected static function newFactory()
    {
        return \Modules\Style\Database\factories\StyleFactory::new();
    }

    public function workingLines()
    {
        return $this->hasMany(WorkingLine::class);
    }

    public function getCompleteQuantityAttribute($value)
    {
        return $this->workingLines()->sum('today_quantity');
    }

    public function efficiency()
    {
        return $this->hasMany(Efficiency::class, 'style_id');
    }
}
