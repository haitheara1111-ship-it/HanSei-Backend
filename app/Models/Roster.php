<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Roster extends Model
{
    protected $table ='rosters'

    protected $primaryKey ='id'

    protected $fillable = [
        'date',
        'shift',
        'status'
    ]
    public function employees()
    {
        return $this->belongsTo(Employee::class)
    }
    
}
