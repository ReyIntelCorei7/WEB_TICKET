<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tiket extends Model
{
    protected $table = 'tikets';

    protected $fillable = [
        'nama',
        'jenis_tiket',
        'jumlah_tiket',
    ];
}
