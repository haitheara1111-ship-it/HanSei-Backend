<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';

    protected $primaryKey = 'id';
    
    protected $fillable = [
        'gmail',
    ];

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
    public function departments()
    {
        return $this->belongsTo(Department::class);
    }
    public function employeeinfos ()
    {
        return $this ->belongsTo(EmployeeInfo::class);
    }
    public function postions ()
    {
        return $this ->belongsTo(Position::class);
    }
    public function rosters ()
    {
        return $this ->hasMany(Roster::class);
    }
    
}
