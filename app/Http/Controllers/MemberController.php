<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data anggota; jika ada kata kunci, filter berdasarkan nama ATAU NIS/NIM
        $members = Member::when($request->search, function ($query, $search) {
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('nis_nim', 'like', "%{$search}%");
        })->latest()->paginate(10)->withQueryString();

        return inertia('Members/Index', [
            'members' => $members,
            'search' => $request->search,
        ]);
    }

    public function create()
    {
        return inertia('Members/Create');
    }

    public function store(Request $request)
    {
        // Validasi data yang dikirim dari form
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => 'required|string|max:50|unique:members,nis_nim',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048', // Validasi file gambar maksimal 2MB
        ]);

        $fotoPath = null;

        // Jika pengguna mengunggah berkas foto
        if ($request->hasFile('foto')) {
            // Simpan foto ke folder storage/app/public/members
            $fotoPath = $request->file('foto')->store('members', 'public');
        }

        // Simpan data ke database
        Member::create([
            'nama' => $request->nama,
            'nis_nim' => $request->nis_nim,
            'no_hp' => $request->no_hp,
            'foto' => $fotoPath,
        ]);

        // Arahkan kembali ke halaman daftar anggota dengan pesan sukses
        return redirect()->route('members.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Member $member)
    {
        //
    }

    public function edit(Member $member)
    {
        return inertia('Members/Edit', [
            'member' => $member,
        ]);
    }

    public function update(Request $request, Member $member)
    {
        // Validasi data (abaikan nis_nim milik anggota itu sendiri saat pengecekan unique)
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => 'required|string|max:50|unique:members,nis_nim,' . $member->id,
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = $member->foto;

        // Jika ada foto baru yang diunggah
        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada di storage
            if ($member->foto && Storage::disk('public')->exists($member->foto)) {
                Storage::disk('public')->delete($member->foto);
            }
            // Simpan foto baru
            $fotoPath = $request->file('foto')->store('members', 'public');
        }

        // Perbarui data di database
        $member->update([
            'nama' => $request->nama,
            'nis_nim' => $request->nis_nim,
            'no_hp' => $request->no_hp,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('members.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Member $member)
    {
        // Hapus foto dari storage jika ada
        if ($member->foto && Storage::disk('public')->exists($member->foto)) {
            Storage::disk('public')->delete($member->foto);
        }

        // Hapus data dari database
        $member->delete();

        return redirect()->route('members.index')->with('success', 'Anggota berhasil dihapus.');
    }
}