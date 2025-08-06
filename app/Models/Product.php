<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // ✅ Tambahkan kolom yang bisa diisi
    protected $fillable = [
        'name',
        'price',
        'category_id',
        'expired_at',
        'modified_by'
    ];
}
