<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Relasi ke model Book
     * Satu kategori bisa memiliki banyak buku.
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Tambahan opsional: format otomatis untuk created_at & updated_at.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
