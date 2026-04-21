<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $books = Book::all();
         return response()->json([
            'message' => 'Menampilkan semua data buku',
            'data' => $books
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
             $validator = Validator::make($request->all(), [
            'title' => 'required|string',
            'author' => 'required|string',
            'stock' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal',
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Book::create($request->all());
        return response()->json([
            'message' => 'Data buku berhasil dibuat',
            'data' => $book
        ], 201);
    }

    /**
     * Display the specified resource.
     */
   public function show(string $id)
{
    $book = Book::find($id);
    if (!$book) {
        return response()->json([
            'message' => 'Data buku tidak ditemukan'
        ], 404);
    }

    return response()->json([
        'message' => 'Menampilkan data buku',
        'data' => $book
    ], 200);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json([
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }

        $request->validate([
            'title' => 'sometimes|required|string',
            'author' => 'sometimes|required|string',
            'stock' => 'sometimes|required|integer',
        ]);

        $book->update($request->all());
        return response()->json([
            'message' => 'Data buku berhasil diperbarui',
            'data' => $book
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
          $book = Book::findOrFail($id);
        if ($book) {
            $book->delete();
            return response()->json([
                'message' => 'Data buku berhasil dihapus'
            ], 200);
        } else {
            return response()->json([
                'message' => 'Data buku tidak ditemukan'
            ], 404);
        }
    }
}
