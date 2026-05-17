<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Bookshelf;

class BookshelfController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bookshelfs = Bookshelf::all(); 
        return view('bookshelfs.index', compact('bookshelfs'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('bookshelfs.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'code' => 'required|unique:bookshelfs',
            'name' => 'required',
        ]);

        Bookshelf::create([
            'code' => $request->code,
            'name' => $request->name,
        ]);

        return redirect()->route('bookshelfs.index')->with('success', 'Rak buku baru berhasil disimpan!');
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
    public function edit(string $id)
    {
        $bookshelf = Bookshelf::findOrFail($id);
        return view('bookshelfs.edit', compact('bookshelf'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'code' => 'required|max:10|unique:bookshelfs,code,'.$id,
            'name' => 'required|max:255',
        ]);

        $bookshelf = Bookshelf::findOrFail($id);
        $bookshelf->update($request->all());

        return redirect()->route('bookshelfs.index')->with('success', 'Data rak berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bookshelf = Bookshelf::findOrFail($id);
        $bookshelf->delete();

        return redirect()->route('bookshelfs.index')->with('success', 'Rak berhasil dihapus!');
    }
}
