<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Bookshelf;
use App\Models\Category;
use App\Models\Book;
use App\Exports\BukuExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Imports\BukuImport;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $books = Book::with(['bookshelf', 'category'])->get();
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bookshelfs = Bookshelf::all();
        $categories = Category::all();
        return view('books.create', compact('bookshelfs', 'categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'author' => 'required',
            'year' => 'required|integer',
            'publisher' => 'required',
            'city' => 'required',
            'bookshelf_id' => 'required',
            'category_id' => 'required',
            'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
        ]);

        if ($request->hasFile('cover')) {
            $filename = time() . '.' . $request->cover->extension();
            $path = $request->file('cover')->storeAs('books/cover', $filename, 'public');
            $validated['cover'] = $filename;
        }

        Book::create($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book)
    {
        $bookshelfs = Bookshelf::all();
        $categories = Category::all();
        return view('books.edit', compact('book', 'bookshelfs', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
        'title' => 'required|max:255',
        'author' => 'required',
        'year' => 'required|integer',
        'publisher' => 'required',
        'city' => 'required',
        'bookshelf_id' => 'required',
        'category_id' => 'required',
        'cover' => 'nullable|image|mimes:jpg,png,jpeg|max:2048'
    ]);

    if ($request->hasFile('cover')) {

        if ($book->cover) {
            Storage::disk('public')->delete('books/cover/' . $book->cover);
        }

        $filename = time() . '.' . $request->cover->extension();
        $request->file('cover')->storeAs('books/cover', $filename, 'public');
        $validated['cover'] = $filename;
    }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        if ($book->cover) {
        Storage::disk('public')->delete('books/cover/' . $book->cover);
    }

    $book->delete();

    return redirect()->route('books.index')->with('success', 'Buku telah dihapus dari katalog!');
    }

    public function exportExcel() {
        return Excel::download(new BukuExport, 'laporan-buku.xlsx');
    }

    public function exportPdf() {
        $data = Book::all();

        $pdf = Pdf::loadView('/books/pdf', compact('data')); 

        return $pdf->download('laporan-buku.pdf');
    }

    public function importExcel(Request $request) 
{
    $request->validate([
        'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    Excel::import(new BukuImport, $request->file('file'));

    return back()->with('success', 'Data berhasil diimport!');
}
}
