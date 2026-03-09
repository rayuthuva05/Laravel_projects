<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'emp_id',
        'desc',
        'start',
        'end',
        'instruction'
    ];
}
