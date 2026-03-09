<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssignTask extends Model
{
    protected $fillable = [
        'id',
        'emp_id',
        'task_id',
        'status'
    ];
}
