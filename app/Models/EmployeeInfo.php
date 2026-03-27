<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EmployeeInfo extends Model
{
    protected $table = 'employee_infos';

    protected $primaryKey = 'id';
    
    protected $fillable = [
        'name',
        'email',
        'phone',
        'dob',
        'sex',
        'img'

    ];

    public function employees()
    {
        return $this->hasOne(Employee::class);
    }
}
