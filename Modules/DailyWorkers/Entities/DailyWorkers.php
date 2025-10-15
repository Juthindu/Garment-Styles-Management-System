<?php

namespace Modules\DailyWorkers\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\Employee\Entities\Employee;
use Modules\WorkingLine\Entities\WorkingLine;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Line\Entities\Line;

class DailyWorkers extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'line_id',
        'employee_id',
        'daily_work_line_id'
    ];
    
    protected static function newFactory()
    {
        return \Modules\DailyWorkers\Database\factories\DailyWorkersFactory::new();
    }

    public function workingLine()
    {
        return $this->belongsTo(WorkingLine::class, 'line_id');
    }

    public function line()
    {
        return $this->belongsTo(Line::class, 'line_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function workLine()
    {
        return $this->belongsTo(DailyWorkLine::class, 'daily_work_line_id');
    }

}
