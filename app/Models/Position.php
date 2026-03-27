<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    protected $table ='positions'

    protected $primaryKey ='id'

    protected $fillable = 
    [
        'position_title',
        'location',
        'salary'
    ];

    public function employees(){
        return $this -> hasMany(Employee::class)
    }
    public function categories()
    {
        return $this -> belongsTo(Category)
    }

    

}


