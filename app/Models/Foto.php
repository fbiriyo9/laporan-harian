<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Foto extends Model
{
    use HasFactory;

    protected $table = 'foto';
    protected $fillable = [
        'kegiatan_id', 'nama_file', 'nama_asli', 'progress', 'path', 'ukuran'
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    // FIX: Method untuk mendapatkan URL foto
    public function getUrlAttribute()
    {
        // Cek apakah file ada di storage
        if (Storage::exists($this->path)) {
            return asset('storage/' . $this->path);
        }
        
        // Fallback jika file tidak ada
        return asset('images/no-image.png'); // atau return null
    }

    // FIX: Method untuk cek apakah file ada
    public function fileExists()
    {
        return Storage::exists($this->path);
    }

    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($foto) {
            // Hapus file dari storage saat record dihapus
            if (Storage::exists($foto->path)) {
                Storage::delete($foto->path);
            }
        });
    }
}