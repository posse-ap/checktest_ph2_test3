<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Genre extends Model
{
    public $timestamps = false;

    protected $fillable = ['name'];

    // このジャンルの本（中間テーブル book_genre を通る）
    public function books()
    {
        return $this->belongsToMany(Book::class);
    }
}
