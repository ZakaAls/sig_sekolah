<?php

namespace App\Http\Controllers;

use App\Models\Sekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SekolahController extends Controller
{
    public function index(Request $request)
    {
        $sekolahs = Sekolah::query()
            ->when($request->q, function ($query, $q) {
                $query->where(function ($qw) use ($q) {
                    $qw->whereLike('npsn', "%{$q}%")
                       ->orWhereLike('nama', "%{$q}%")
                       ->orWhereLike('kecamatan', "%{$q}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.sekolah.index', compact('sekolahs'));
    }

    public function create()
    {
        return view('admin.sekolah.create');
    }

    public function store(Request $request)
    {
        Sekolah::create($request->validate($this->rules()));

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil ditambahkan.');
    }

    public function edit(Sekolah $sekolah)
    {
        // Membatasi akses agar akun sekolah lain atau unauthorized user tidak bisa asal edit
        Gate::authorize('update', $sekolah);

        return view('admin.sekolah.edit', compact('sekolah'));
    }

    public function update(Request $request, Sekolah $sekolah)
    {
        Gate::authorize('update', $sekolah);

        $rules = $this->rules($sekolah->id);

        // Jika user yang login adalah role 'sekolah', abaikan validasi npsn agar tidak wajib diubah/dicek unik
        if (auth()->user()->role === 'sekolah') {
            unset($rules['npsn']);
        }

        $data = $request->validate($rules);

        // Pastikan jika role sekolah, npsn tetap dikunci menggunakan data lama yang asli
        if (auth()->user()->role === 'sekolah') {
            $data['npsn'] = $sekolah->npsn;
        }

        $sekolah->update($data);

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil diperbarui.');
    }

    public function destroy(Sekolah $sekolah)
    {
        $sekolah->delete();

        return redirect()->route('admin.sekolah.index')
            ->with('success', 'Data sekolah berhasil dihapus.');
    }

    private function rules(?int $id = null): array
    {
        return [
            'npsn'      => ['required', 'digits:8',
                            Rule::unique('sekolahs', 'npsn')->ignore($id)],
            'nama'      => ['required', 'string', 'max:255'],
            'jenjang'   => ['required', Rule::in(['SD', 'SMP', 'SMA', 'SMK'])],
            'status'    => ['required', Rule::in(['Negeri', 'Swasta'])],
            'alamat'    => ['required', 'string'],
            'kecamatan' => ['required', 'string', 'max:100'],
            'telepon'   => ['nullable', 'string', 'max:20'],
            'latitude'  => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ];
    }
}