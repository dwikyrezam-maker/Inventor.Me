<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'type',
        'is_active'
    ];

    // Jika di migration ada soft deletes, tambahkan trait SoftDeletes
    // use SoftDeletes;
}