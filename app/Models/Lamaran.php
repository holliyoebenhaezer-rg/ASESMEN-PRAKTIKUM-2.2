<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    protected $fillable = [
    'job_id',
    'user_id',
    'nama_pelamar',
    'usia',
    'pendidikan',
    'cv',
    'status',
    ];

    public function user (){
        return $this->belongsTo(User::class);
    }

    public function job(){
        return $this->belongsTo(job::class);
    }
}
