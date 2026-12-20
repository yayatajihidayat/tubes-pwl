<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'buku';
    protected $primaryKey = 'kd_buku';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'kd_buku',
        'judul_buku',
        'tahun_terbit',
        'kd_kategori',
    ];
}
