<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json([
            'message' => 'Menampilkan semua data siswa',
            
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $request->validate([
          'nama' => 'required|string',
          'kelas' => 'required|integer',
          'jurusan' => 'required|string',
          'hobi' => 'required|in:olahraga,musik,baca buku',
      ]);

        $student = Student::create($request->all());
        return response()->json([
            'message' => 'Data siswa berhasil dibuat',
            'data' => $student
        ], 201); 
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }
        return response()->json([
            'message' => 'Menampilkan data siswa',
            'data' => $student
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $student = Student::find($id);
        if (!$student) {
            return response()->json([
                'message' => 'Data siswa tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'nama' => 'sometimes|required|string',
            'kelas' => 'sometimes|required|integer',
            'jurusan' => 'sometimes|required|string',
            'hobi' => 'sometimes|required|in:olahraga,musik,baca buku',
        ]);

        $student->update($request->all());
        return response()->json([
            'message' => 'Data siswa berhasil diperbarui',
            'data' => $student
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrfail($id);
        $student->delete();
        return response()->json([
            'message' => 'Data siswa berhasil dihapus'
        ], 200);}
}
