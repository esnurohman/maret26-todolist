<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todos extends Model
{
    // protected $table = 'todos';
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'is_completed',
        'due_date',
        'priority',
    ];

    protected $casts = [
    'due_date' => 'datetime',
];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}