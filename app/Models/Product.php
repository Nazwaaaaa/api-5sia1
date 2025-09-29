<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;
    // Izinkan semua kolom diisi secara massal (mass assignment)
    protected $guarded = [];

    // Format data saat dipanggil
    protected $casts = [
        'is_available' => 'boolean',
    ];

    // Sembunyikan kolom tertentu
    protected $hidden = ['image_path'];

    // Sisipkan data baru pada objek produk
    protected $appends = ['image_url'];

    // Format alamat gambar menjadi url
    public function imageUrl(): Attribute
    {
        return Attribute::make(
            // get: format data saat dipanggil dari database
            // ternary(short) if untuk memeriksa kolom image_path
            get: fn() => $this->image_path
            // return url foto
            ? Storage::disk('public')
            ->url($this->image_path)
            : null
            // return null jika tidak ada
            // set: format data yang akan disimpan ke database
        );
    }

    // Relasi produk dengan user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

} // End Class