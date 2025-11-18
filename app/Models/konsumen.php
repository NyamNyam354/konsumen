<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class konsumen extends Model
{
    /** @use HasFactory<\Database\Factories\KonsumenFactory> */
    use HasFactory;
    protected $fillable = [
        'nama',
        'usia',
        'ttl',
        'jeniskelamin',
        'alamat',
    ];
}
