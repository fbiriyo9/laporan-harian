<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pegawai extends Model
{
    use HasFactory;

    protected $table = 'pegawai';
    protected $fillable = [
        'nama', 'nip', 'lokasi_id', 'jabatan_id', 'email', 'telepon'
    ];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }
}