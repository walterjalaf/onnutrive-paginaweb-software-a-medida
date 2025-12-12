<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Budin extends Model
{
    /** @use HasFactory<\Database\Factories\BudinFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'budines';

    protected $fillable = [
        'name',
        'image_path',
        'description',
    ];
}
