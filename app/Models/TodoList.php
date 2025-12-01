<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TodoList extends Model
{
    use HasFactory;

    // Nama tabel (opsional, default: todo_lists)
    protected $table = 'todo_lists';

    // Field yang boleh diisi massal
    protected $fillable = ['name'];

    // Relasi: satu TodoList punya banyak Task
    public function tasks()
    {
        return $this->hasMany(Task::class, 'todo_list_id');
    }
}
