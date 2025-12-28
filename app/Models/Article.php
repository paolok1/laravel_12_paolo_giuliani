<?php

namespace App\Models;

use App\Models\Genre;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
        protected $fillable = [
        'name',
        'description',
        'brand',
        'img'
        
    ];

        public function genres(){
        return $this->belongsToMany(Genre::class);
    }
}
