<?php

namespace Modules\Efficiency\Entities;

use Modules\Line\Entities\Line;
use Modules\Style\Entities\Style;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Employee\Entities\Employee;

class Efficiency extends Model
{
    use HasFactory;

     protected $fillable = [
        'date',
        'employee_id',
        'line_id',
        'style_id',
        'day_efficiency',
        'amount',
        'etf_no',
    ];
    
    protected static function newFactory()
    {
        return \Modules\Efficiency\Database\factories\EfficiencyFactory::new();
    }

    public function line()
    {
        return $this->belongsTo(Line::class , 'line_id');
    }

    public function style()
    {
        return $this->belongsTo(Style::class , 'style_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}