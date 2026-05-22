<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // Tambahkan ini di atas jika belum ada

class Gaji extends Model
{
    protected $fillable = ['user_id', 'bulan', 'gaji_pokok', 'tunjangan', 'potongan', 'gaji_bersih'];

    // TAMBAHKAN FUNGSI RELASI INI:
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
