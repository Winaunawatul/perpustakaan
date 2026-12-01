<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class BukuController extends Controller
{
    // Menampilkan daftar buku
    public function index(Request $request)
    {
        $search = $request->input('search');

        $books = Book::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('pengarang', 'like', "%{$search}%")
                        ->orWhere('kode_buku', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return Inertia::render('Buku', [
            'books' => $books,
            'filters' => [
                'search' => $search,
            ],
            'flash' => [
                'success' => session('success'),
            ],
        ]);
    }

    // AJAX pencarian buku
    public function search(Request $request)
    {
        $search = $request->input('q');

        $books = Book::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', "%{$search}%")
                        ->orWhere('pengarang', 'like', "%{$search}%")
                        ->orWhere('kode_buku', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return response()->json($books);
    }

    // AJAX pengecekan kode buku realtime
    public function cekKode(Request $request)
    {
        $kodeBuku = trim($request->input('kode_buku', ''));

        if ($kodeBuku === '') {
            return response()->json([
                'tersedia' => false,
                'pesan' => 'Kode buku wajib diisi.',
            ]);
        }

        $sudahAda = Book::where('kode_buku', $kodeBuku)->exists();

        return response()->json([
            'tersedia' => !$sudahAda,
            'pesan' => $sudahAda
                ? 'Kode buku sudah digunakan.'
                : 'Kode buku tersedia.',
        ]);
    }

    // Form tambah buku
    public function create()
    {
        return Inertia::render('BukuCreate');
    }

    // Simpan buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_buku' => 'required|string|max:50|unique:books,kode_buku',
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun' => 'nullable|digits:4',
            'stok' => 'required|integer|min:0',
        ]);

        Book::create($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan.');
    }

    // Form edit buku
    public function edit(Book $book)
    {
        return Inertia::render('BukuEdit', [
            'book' => $book,
        ]);
    }

    // Perbarui buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'kode_buku' => [
                'required',
                'string',
                'max:50',
                Rule::unique('books', 'kode_buku')->ignore($book->id),
            ],
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'nullable|string|max:255',
            'tahun' => 'nullable|digits:4',
            'stok' => 'required|integer|min:0',
        ]);

        $book->update($validated);

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil diperbarui.');
    }

    // Hapus buku
    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()
            ->route('books.index')
            ->with('success', 'Buku berhasil dihapus.');
    }
}
