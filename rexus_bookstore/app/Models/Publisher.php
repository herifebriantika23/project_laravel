<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Publisher extends Model
{
    use HasFactory;

    // Kolom yang dapat diisi
    protected $fillable = [
        'name',
        'address',
    ];

    /**
     * Relasi ke model Book
     * Satu publisher dapat menerbitkan banyak buku.
     */
    public function books()
    {
        return $this->hasMany(Book::class);
    }

    /**
     * Format otomatis tanggal created_at & updated_at
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}


