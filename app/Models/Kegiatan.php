<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';
    protected $fillable = [
        'laporan_id', 'tanggal_kegiatan', 'deskripsi', 'urutan'
    ];

    protected $casts = [
        'tanggal_kegiatan' => 'date',
    ];

    public function laporan()
    {
        return $this->belongsTo(Laporan::class);
    }

    public function foto()
    {
        return $this->hasMany(Foto::class);
    }

    public function getFotoByProgress($progress)
    {
        return $this->foto()->where('progress', $progress)->first();
    }
}