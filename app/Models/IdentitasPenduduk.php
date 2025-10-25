<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IdentitasPenduduk extends Model
{
    use HasFactory;

    // Nama tabel yang kita pakai
    protected $table = 'identitas_penduduk';

    // Primary Key kita adalah 'NIK'
    protected $primaryKey = 'NIK';

    // Beritahu Eloquent bahwa PK kita bukan auto-incrementing
    public $incrementing = false;

    // Beritahu Eloquent bahwa PK kita adalah string
    protected $keyType = 'string';

    // Kolom yang boleh diisi secara massal (penting untuk API)
    protected $fillable = [
        'NIK',
        'nama',
        'tempat_lahir',
        'jenis_kelamin',
        'alamat',
        'pekerjaan',
    ];
}
