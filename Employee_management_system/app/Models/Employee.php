<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'emp_id',
        'full_name',
        'email',
        'phone',
        'address',
        'age',
        'postion',
        'join_date',
        'period',
        'resume',
    ];
}
