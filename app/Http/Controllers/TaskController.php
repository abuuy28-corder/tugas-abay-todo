<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\TodoList;

class TaskController extends Controller
{
    // Menampilkan semua task dengan status dan relasi list
    public function all()
    {
        // Ambil semua task beserta relasi list, urutkan berdasarkan status dan tanggal
        $allTasks = Task::with('list')
            ->orderBy('is_done', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('tasks.all', compact('allTasks'));
    }

    // Menambahkan task baru ke sebuah Todo List
    public function store(Request $request, $listId)
    {
        // Pastikan TodoList ada
        $todoList = TodoList::findOrFail($listId);

        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        // Buat task baru
        $todoList->tasks()->create([
            'name' => $request->name,
            'is_done' => false
        ]);

        return back()->with('success', 'Task berhasil ditambahkan!');
    }

    // Mengupdate nama task
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $task->update([
            'name' => $request->name
        ]);

        return back()->with('success', 'Task berhasil diperbarui!');
    }

    // Menghapus task
    public function destroy(Task $task)
    {
        $task->delete();
        return back()->with('success', 'Task berhasil dihapus!');
    }

    // Menandai task sebagai selesai
    public function done(Task $task)
    {
        if (!$task->is_done) {
            $task->update(['is_done' => true]);
            return back()->with('success', 'Task telah selesai!');
        }

        return back()->with('info', 'Task sudah selesai sebelumnya.');
    }
}
