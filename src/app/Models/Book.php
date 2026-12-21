<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // books には created_at・updated_at の列はない
    public $timestamps = false;

    protected $fillable = ['title', 'author', 'shelf', 'published_year'];

    // この本のジャンル（中間テーブル book_genre を通る）
    public function genres()
    {
        return $this->belongsToMany(Genre::class);
    }

    // この本の貸し出しの記録（返したものも含む）
    public function loans()
    {
        return $this->hasMany(Loan::class);
    }
}
