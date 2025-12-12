<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Postre extends Model
{
    /** @use HasFactory<\Database\Factories\PostreFactory> */
    use HasFactory, SoftDeletes;

    protected $table = 'postres';

    protected $fillable = [
        'name',
        'image_path',
        'description',
    ];
}
