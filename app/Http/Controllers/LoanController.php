<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'book'])
            ->orderByDesc('id')
            ->paginate(10);

        return Inertia::render('Loans/Index', [
            'loans' => $loans,
        ]);
    }

    public function create()
    {
        return Inertia::render('Loans/Create', [
            'members' => Member::orderBy('nama')->get(),
            'books' => Book::where('stok', '>', 0)
                ->orderBy('judul')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id' => 'required|exists:books,id',
        ]);

        DB::transaction(function () use ($validated) {

            // Periksa maksimal 3 peminjaman aktif
            $jumlahPinjaman = Loan::where('member_id', $validated['member_id'])
                ->where('status', 'dipinjam')
                ->count();

            if ($jumlahPinjaman >= 3) {
                throw ValidationException::withMessages([
                    'member_id' => 'Anggota maksimal meminjam 3 buku.',
                ]);
            }

            // Periksa stok buku
            $book = Book::whereKey($validated['book_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($book->stok < 1) {
                throw ValidationException::withMessages([
                    'book_id' => 'Stok buku habis.',
                ]);
            }

            // Simpan transaksi peminjaman
            Loan::create([
                'member_id' => $validated['member_id'],
                'book_id' => $validated['book_id'],
                'tanggal_pinjam' => now()->toDateString(),
                'tanggal_kembali_rencana' => now()->addDays(14)->toDateString(),
                'status' => 'dipinjam',
            ]);

            // Kurangi stok buku
            $book->decrement('stok');
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil disimpan.');
    }
}
