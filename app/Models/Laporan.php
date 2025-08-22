<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';
    protected $fillable = [
        'lokasi_id', 'jabatan_id', 'pegawai_id', 'tanggal_laporan', 'status', 'catatan'
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
    ];

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function pegawai()
    {
        return $this->belongsTo(Pegawai::class);
    }

    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class)->orderBy('urutan');
    }
}