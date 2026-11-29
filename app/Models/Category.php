<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'meta_title',
        'meta_key',
        'meta_description',
        'image'
    ];
    public function articles()
    {
        return $this->belongsToMany(Article::class);
    }
}
