<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
  protected $table = 'attendances';

    protected $primaryKey = 'id';
    
    protected $fillable = [
        'date',
        'time',
        'type',
        'check_in_time',
        'check_out_time',
        'status',
        'update_at'

    ];

    public function employees()
    {
        return $this->belongsTo(Employee::class);
    }
}
