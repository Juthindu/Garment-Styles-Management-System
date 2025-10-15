<?php

namespace Modules\Line\Entities;

use Illuminate\Database\Eloquent\Model;
use Modules\WorkingLine\Entities\WorkingLine;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Modules\DailyWorkers\Entities\DailyWorkers;
use Modules\Efficiency\Entities\Efficiency;

class Line extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'line_number',
        'number_of_machine',
    ];
    
    protected static function newFactory()
    {
        return \Modules\Line\Database\factories\LineFactory::new();
    }

    // In Line.php
    public function workingLines()
    {
        return $this->hasMany(WorkingLine::class, 'line_id');
    }

    public function efficiency()
    {
        return $this->hasMany(Efficiency::class, 'line_id');
    }

    public function dailyWorker()
    {
        return $this->hasMany(DailyWorkers::class, 'line_id');
    }

}
