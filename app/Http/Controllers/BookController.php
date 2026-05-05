<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Bookshelf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['books'] = Book::all();
        return view('books.index', $data);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['bookshelves'] = Bookshelf::pluck('name', 'id');
        return view('books.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'title'=> 'required|max:255',
        'author' => 'required|max:255',
        'year' => 'required|integer|digits:4|min:1900|max:'.date('Y'),
        'publisher' => 'required|max:255',
        'city' => 'required|max:255',
        'cover' => 'required|image',
        'bookshelf_id' => 'required',
    ]);

    // DEBUG (hapus kalau sudah jalan)

    if ($request->hasFile('cover')) {
        $path = $request->file('cover')->store('cover_buku', 'public');
        $validated['cover'] = $path;
    }

    Book::create($validated);

    return redirect()->route('book.index')->with([
        'message' => 'Data Berhasil Disimpan!',
        'alert-type' => 'success'
    ]);
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $book = Book::findOrFail($id);
    $bookshelves = Bookshelf::pluck('name', 'id');

    return view('books.create', compact('book', 'bookshelves'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
    $book = Book::findOrFail($id);

    $validated = $request->validate([
        'title'=> 'required|max:255',
        'author' => 'required|max:255',
        'year' => 'required|integer|digits:4|min:1900|max:'.date('Y'),
        'publisher' => 'required|max:255',
        'city' => 'required|max:255',
        'cover' => 'nullable|image',
        'bookshelf_id' => 'required',
    ]);

    // kalau upload cover baru
    if ($request->hasFile('cover')) {

        // hapus cover lama
        if ($book->cover && Storage::disk('public')->exists($book->cover)) {
            Storage::disk('public')->delete($book->cover);
        }

        // simpan cover baru
        $path = $request->file('cover')->store('cover_buku', 'public');
        $validated['cover'] = $path;
    }

    $book->update($validated);

    return redirect()->route('book.index')->with([
        'message' => 'Data berhasil diupdate!',
        'alert-type' => 'success'
    ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
    $book = Book::findOrFail($id);

    // hapus file cover
    if ($book->cover && Storage::disk('public')->exists($book->cover)) {
        Storage::disk('public')->delete($book->cover);
    }

    // hapus data
    $book->delete();

    return redirect()->route('book.index')->with([
        'message' => 'Data berhasil dihapus!',
        'alert-type' => 'success'
    ]);
    }
}
