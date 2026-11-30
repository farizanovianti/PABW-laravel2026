<?php

namespace App\Http\Controllers;

use App\Http\Requests\Books\StoreBooksRequest;
use App\Http\Requests\Books\UpdateBooksRequest;
use App\Models\Books;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BooksController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return response()->json(Books::latest()->get()); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBooksRequest $request)
    {
        $data = $request->safe()->only(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);
        
        if($request->hasFile('file')){
            $data = [...$data, ...$this->storeFile($request->file('file'))];
        }

        $book = Books::create($data);
        return response()->json($book, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        return response()->json($this->findBook($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBooksRequest $request, $id)
    {
        $book = $this->findBook($id);
        $data = $request->safe()->only(['judul', 'penulis', 'penerbit', 'tahun_terbit', 'stok']);

        if($request->hasFile('file')) {
            $this->deleteFile($book);
            $data = [...$data, ...$this->storeFile($request->file('file'))];
        }elseif($request->boolean('remove_file')){
            $this->deleteFile($book);
            $data = [...$data, 'cover' => null, 'file_name' => null];
        }

        $book->update($data);
        return response()->json($book);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $book = $this->findBook($id);
        $this->deleteFile($book); 
        $book->delete();
        return response()->json(['message' => 'Book berhasil dihapus']);
    }

    private function findBook($id) 
    { 
        $book = Books::find($id); 
        if (!$book) {
            abort(404, 'Books tidak ditemukan'); 
        } 
        return $book; 
    }

    public function file($id) {
        $book = $this->findBook($id);

        if (! $book->cover || ! Storage::disk('local')->exists($book->cover)) {
            abort(404, 'File tidak ditemukan');
        }

        return Storage::disk('local')->response($book->cover, $book->file_name, [], 'inline');
    }

    public function storeFile(UploadedFile $file) {
        return [
            'cover' => $file->store('books', 'local'),
            'file_name' => $file->getClientOriginalName(),
        ];
    }

    private function deleteFile(Books $book): void
    {
        if ($book->cover) {
            Storage::disk('local')->delete($book->cover);
        }
    }
}
