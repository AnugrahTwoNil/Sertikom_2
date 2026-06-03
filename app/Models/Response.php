<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Response extends Model
{
    protected $fillable = [
        'pengaduan_id',
        'admin_id',
        'response',
    ];
}
