<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Query extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'project_type',
        'budget',
        'message',
        'file_path',
        'status',
        'admin_notes',
    ];
}
