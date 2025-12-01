<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TodoList; // Pastikan model ini ada di app/Models/TodoList.php

class TodoController extends Controller
{
    // Menampilkan semua list beserta tasks-nya
    public function index()
    {
        // with('tasks') digunakan agar relasi tasks ikut di-load
        $lists = TodoList::with('tasks')->get();
        return view('todo.index', compact('lists'));
    }

    // Menampilkan form untuk membuat list baru
    public function create()
    {
        return view('todo.create');
    }

    // Menyimpan list baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        TodoList::create([
            'name' => $request->name
        ]);

        return redirect()->route('lists.index')
                         ->with('success', 'List berhasil dibuat!');
    }

    // Menampilkan form edit untuk list tertentu
    public function edit($id)
    {
        $list = TodoList::findOrFail($id);
        return view('todo.edit', compact('list'));
    }

    // Update data list berdasarkan ID
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $list = TodoList::findOrFail($id);
        $list->update([
            'name' => $request->name
        ]);

        return redirect()->route('lists.index')
                         ->with('success', 'List berhasil diperbarui!');
    }

    // Menghapus list berdasarkan ID
    public function destroy($id)
    {
        $list = TodoList::findOrFail($id);
        $list->delete();

        return redirect()->route('lists.index')
                         ->with('success', 'List berhasil dihapus!');
    }
}
