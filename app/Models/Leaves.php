<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Leave extends Model
{
 protected $table = 'leaves';

    protected $primaryKey = 'id';
    
    protected $fillable = [
        'leave_type',
        'start_date',
        'end_date',
        'reason',
        'status',
        'gmail'
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
