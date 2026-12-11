<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task; // Jangan lupa import Model Task

class TaskController extends Controller
{
    // 1. Fungsi untuk menampilkan semua data (Read)
    public function index()
    {
        $tasks = Task::latest()->get(); // Mengambil semua data, urutkan dari yang terbaru
        return view('tasks.index', compact('tasks')); // Kirim ke view index
    }

    // 2. Fungsi untuk menyimpan data baru (Create)
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        // Simpan ke database
        Task::create([
            'name' => $request->name,
            'description' => $request->description,
            // status otomatis 'pending' karena default dari database
        ]);

        // Redirect kembali ke halaman utama dengan pesan sukses
        return redirect('/')->with('success', 'Tugas berhasil ditambahkan.');
    }

    // 3. Fungsi untuk menampilkan form edit
    public function edit($id)
    {
        $task = Task::findOrFail($id); // Cari task berdasarkan ID, kalau tidak ada muncul error 404
        return view('tasks.edit', compact('task'));
    }

    // 4. Fungsi untuk menyimpan perubahan (Update)
    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:pending,completed',
        ]);

        $task = Task::findOrFail($id);
        
        // Update data
        $task->update([
            'name' => $request->name,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect('/')->with('success', 'Tugas berhasil diperbarui.');
    }

    // 5. Fungsi untuk menghapus data (Delete)
    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect('/')->with('success', 'Tugas berhasil dihapus.');
    }
}