<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Job extends Model
{
    protected $fillable = [
        'judul',
        'perusahaan',
        'lokasi',
        'deskripsi',
        'tipe_pekerjaan',
        'gaji',
    ];
}
