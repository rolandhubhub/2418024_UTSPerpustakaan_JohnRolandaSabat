<?php

namespace App\Http\Controllers;

use App\Models\books;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = books::paginate(10);
        return response()->json([
            'data' => $books
        ]);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $books = books::create([
            'title' => $request->title,
            'author' => $request->author,
            'year' => $request->year,
            'stock' => $request->stock
        ]);

        return response()->json([
            'data' => $books
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(books $books)
    {
        $book = Book::find($id);
        if ($book) {
            return response()->json([
                'status'  => true,
                'message' => 'Detail Data Buku',
                'data'    => $book
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'message' => 'Data tidak ditemukan',
            'data'    => null
        ], 404);
    }

   

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{

    $data = \App\Models\books::find($id);

    if (!$data) {
        return response()->json([
            'status'  => false,
            'message' => 'Data tidak ditemukan',
            'data'    => null
        ], 404);
    }

    $data->update([
        'title'  => $request->title,
        'author' => $request->author,
        'year'   => $request->year,
        'stock'  => $request->stock,
    ]);

    return response()->json([
        'status'  => true,
        'message' => 'Data berhasil diubah',
        'data'    => $data
    ], 200);
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    $book = \App\Models\books::find($id);

    if (!$book) {
        return response()->json([
            'status'  => false,
            'message' => 'Data tidak ditemukan',
            'data'    => null
        ], 404);
    }

    $book->delete();

    return response()->json([
        'status'  => true,
        'message' => 'Data berhasil dihapus',
        'data'    => null 
    ], 200);
}
}
