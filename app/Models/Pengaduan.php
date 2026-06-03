<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    protected $fillable = [
        'user_id',
        'judul_pengaduan',
        'isi_pengaduan',
        'lokasi',
        'foto',
        'status',
    ];

    public function responses()
{
    return $this->hasMany(Response::class);
}

public function user()
{
    return $this->belongsTo(User::class);
}

}
