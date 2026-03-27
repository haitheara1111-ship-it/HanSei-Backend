<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'Departments';

    protected $primaryKey = 'id';
    
    protected $fillable = [
        'department_name',
    ];

    public function employees()
    {
        return $this->hasMany(Employee::class);
    }
}
