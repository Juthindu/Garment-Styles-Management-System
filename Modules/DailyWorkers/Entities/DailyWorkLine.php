<?php

namespace Modules\DailyWorkers\Entities;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\Employee\Entities\Employee;
use Modules\Line\Entities\Line;

class DailyWorkLine extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'line_id',
        'employee_id'
    ];
    
    protected static function newFactory()
    {
        return \Modules\DailyWorkers\Database\factories\DailyWorkLineFactory::new();
    }

    public function workers()
    {
        return $this->hasMany(DailyWorkers::class, 'daily_work_line_id');
    }

    public function line()
    {
        return $this->belongsTo(Line::class, 'line_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }
}
