<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    protected $fillable = ['name', 'bio'];

    public function author()
    {
        return $this->hasOne(Author::class);
    }
    public function books()
    {
        return $this->belongsToMany(Book::class);
    }
}
