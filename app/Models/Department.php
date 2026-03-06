<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departments';

    protected $fillable = [
        'dpt_id',
        'division_id',
        'department',
        'level',
        'parent',
        'alloc',
        'status'

        ];
}
