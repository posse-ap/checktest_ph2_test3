<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    // user_id は入れない。だれが借りたかは、いつもログイン中のユーザーから決める
    protected $fillable = ['due_on', 'returned_at'];

    // due_on は日付、returned_at は日時として扱う
    protected function casts(): array
    {
        return [
            'due_on' => 'date',
            'returned_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
