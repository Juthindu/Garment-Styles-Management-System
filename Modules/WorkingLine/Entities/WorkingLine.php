<?php

namespace Modules\WorkingLine\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\Line\Entities\Line;
use Modules\Style\Entities\Style;

class WorkingLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'line_id',
        'style_id',
        'today_quantity',
        'today_efficiency',
        'date_count',
        'smv'

    ];
    
    protected static function newFactory()
    {
        return \Modules\WorkingLine\Database\factories\WorkingLineFactory::new();
    }

    public function line()
    {
        return $this->belongsTo(Line::class, 'line_id');
    }

    public function style()
    {
        return $this->belongsTo(Style::class, 'style_id');
    }

}
