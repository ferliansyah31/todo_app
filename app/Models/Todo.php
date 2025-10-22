<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    use HasFactory;

    // nama tabel (optional, kalau tidak sesuai konvensi)
    protected $table = 'todos';

    // kolom yang boleh diisi melalui mass assignment
    protected $fillable = [
        'title',
        'date',
        'description',
        'user_id',
        'status',
        'done_time', // atau 'done_date' jika itu nama kolom kamu
    ];
}
