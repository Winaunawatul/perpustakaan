<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    // Menampilkan daftar anggota
    public function index(Request $request)
    {
        $search = $request->input('search');

        $members = Member::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis_nim', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return inertia('Members/Index', [
            'members' => $members,
            'search' => $search,
        ]);
    }

    // AJAX pencarian anggota
    public function search(Request $request)
    {
        $search = $request->input('q');

        $members = Member::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis_nim', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return response()->json($members);
    }

    // AJAX pengecekan NIS/NIM realtime
    public function cekNis(Request $request)
    {
        $nisNim = $request->input('nis_nim');
        $abaikan = $request->input('abaikan');

        $query = Member::where('nis_nim', $nisNim);

        if ($abaikan) {
            $query->where('id', '!=', $abaikan);
        }

        return response()->json([
            'tersedia' => !$query->exists(),
            'pesan' => $query->exists()
                ? 'NIS/NIM sudah digunakan.'
                : 'NIS/NIM tersedia.',
        ]);
    }

    // Form tambah anggota
    public function create()
    {
        return inertia('Members/Create');
    }

    // Simpan anggota baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => 'required|string|max:50|unique:members,nis_nim',
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('members', 'public');
        }

        Member::create([
            'nama' => $validated['nama'],
            'nis_nim' => $validated['nis_nim'],
            'no_hp' => $validated['no_hp'] ?? null,
            'foto' => $fotoPath,
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    // Detail anggota
    public function show(Member $member)
    {
        return inertia('Members/Show', [
            'member' => $member,
        ]);
    }

    // Form edit anggota
    public function edit(Member $member)
    {
        return inertia('Members/Edit', [
            'member' => $member,
        ]);
    }

    // Perbarui anggota
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis_nim' => [
                'required',
                'string',
                'max:50',
                Rule::unique('members', 'nis_nim')->ignore($member->id),
            ],
            'no_hp' => 'nullable|string|max:20',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoPath = $member->foto;

        if ($request->hasFile('foto')) {
            if ($member->foto && Storage::disk('public')->exists($member->foto)) {
                Storage::disk('public')->delete($member->foto);
            }

            $fotoPath = $request->file('foto')->store('members', 'public');
        }

        $member->update([
            'nama' => $validated['nama'],
            'nis_nim' => $validated['nis_nim'],
            'no_hp' => $validated['no_hp'] ?? null,
            'foto' => $fotoPath,
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    // Hapus anggota
    public function destroy(Member $member)
    {
        if ($member->foto && Storage::disk('public')->exists($member->foto)) {
            Storage::disk('public')->delete($member->foto);
        }

        $member->delete();

        return redirect()
            ->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
