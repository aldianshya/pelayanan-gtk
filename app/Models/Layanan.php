<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Layanan extends Model
{
    protected $fillable = [
        'user_id', 'jenis_layanan', 'dokumen_persyaratan',
        'dokumen_hasil', 'status', 'keterangan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
