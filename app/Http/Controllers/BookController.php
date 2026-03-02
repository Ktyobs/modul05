<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        // ================= SEARCH =================
        if ($request->search) {
            $query->where('judul', 'like', '%' . $request->search . '%');
        }

        // ================= FILTER CATEGORY =================
        if ($request->category_id) {
            $query->where('category_id', $request->category_id);
        }

        $books = $query->get();

        // ================= TOTAL BOOKS =================
        $totalBooks = Book::count();

        // ================= GET ALL CATEGORIES =================
        $categories = Category::all();

        // ================= TOTAL PER CATEGORY =================
        $totalPerCategory = [];

        foreach ($categories as $category) {
            $totalPerCategory[$category->id] =
                Book::where('category_id', $category->id)->count();
        }

        return view('books.index', compact(
            'books',
            'categories',
            'totalBooks',
            'totalPerCategory'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'judul'        => 'required',
            'penulis'      => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric',
        ]);

        Book::create($request->all());

        return redirect()
            ->route('books.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id'  => 'required|exists:categories,id',
            'judul'        => 'required',
            'penulis'      => 'required',
            'tahun_terbit' => 'required|numeric',
            'stok'         => 'required|numeric',
        ]);

        $book = Book::findOrFail($id);
        $book->update($request->all());

        return redirect()
            ->route('books.index')
            ->with('success', 'Data berhasil diupdate');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Data berhasil dihapus');
    }
}