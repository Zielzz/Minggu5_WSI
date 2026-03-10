<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prestasi extends Model
{
    use HasFactory;

    protected $table = 'prestasis';

    protected $fillable = [
        'biodata_id',
        'judul',
        'institusi',
        'tahun',
        'keterangan',
    ];

    public function biodata()
    {
        return $this->belongsTo(Biodata::class);
    }
}