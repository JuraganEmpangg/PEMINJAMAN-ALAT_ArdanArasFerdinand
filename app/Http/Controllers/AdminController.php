<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Alat;
use App\Models\Peminjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
    {
        $totalInventaris = Alat::count();

        $menunggu = Peminjaman::where('status', 'menunggu')->count();
        $dipinjam = Peminjaman::where('status', 'disetujui')->count();
        $selesai = Peminjaman::where('status', 'kembali')->count();

        return view('admin.dashboard', compact(
            'totalInventaris',
            'menunggu',
            'dipinjam',
            'selesai'
        ));
    }

    //KELOLA KATEGORI
    public function kategori()
    {
        $kategoris = Kategori::all();
        return view('admin.kategori', compact('kategoris'));
    }

    public function storeKategori(Request $req)
    {
        Kategori::create($req->all());
        return back()->with('success', 'Kategori ditambah');
    }

    public function destroyKategori($id)
    {
        Kategori::destroy($id);
        return back()->with('success', 'Kategori Dihapus');
    }

    public function editKategori($id)
    {
        $kategori = Kategori::findOrFail($id);
        return view('admin.edit_kategori', compact('kategori'));
    }

    public function updateKategori(Request $req, $id)
    {
        $k = Kategori::findOrFail($id);
        $k->update($req->all());
        return redirect()->route('admin.kategori')->with('success', 'Kategori diUpdate');
    }

    // ALAT
    public function alat()
    {
        $alats = Alat::with('kategori')->get();
        $kategoris = Kategori::all();
        return view('admin.alat', compact('alats', 'kategoris'));
    }

    public function storeAlat(Request $req)
    {
        // VALIDASI
        $req->validate([
            'nama_alat'   => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png,jfif|max:2048'
        ]);

        // SIAPKAN DATA
        $data = [
            'nama_alat'   => $req->nama_alat,
            'kategori_id' => $req->kategori_id,
            'stok'        => $req->stok,
        ];

        // HANDLE UPLOAD GAMBAR
        if ($req->hasFile('gambar')) {
            $file = $req->file('gambar');

            // bikin nama unik
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            // simpan ke storage/app/public/gambar_alat
            $file->storeAs('gambar_alat', $namaFile, 'public');

            $data['gambar'] = $namaFile;
        }

        // SIMPAN KE DATABASE
        Alat::create($data);

        return back()->with('success', 'Alat berhasil ditambahkan');
    }

    public function destroyAlat($id)
    {
        $alat = Alat::findOrFail($id);

        if ($alat->gambar) {
            Storage::disk('public')->delete('gambar_alat/' . $alat->gambar);
        }

        $alat->delete();

        return back()->with('success', 'Alat Dihapus');
    }

    public function editAlat($id)
    {
        $alat = Alat::findOrFail($id);
        $kategoris = Kategori::all();
        return view('admin.edit_alat', compact('alat', 'kategoris'));
    }

   public function updateAlat(Request $req, $id)
    {
        $a = Alat::findOrFail($id);

        $data = [
            'nama_alat' => $req->nama_alat,
            'kategori_id' => $req->kategori_id,
            'stok' => $req->stok,
        ];

        // 🔥 BAGIAN YANG KAMU TANYA TARUH DI SINI
        if ($req->hasFile('gambar')) {

            // hapus gambar lama
            if ($a->gambar) {
                Storage::disk('public')->delete('gambar_alat/' . $a->gambar);
            }

            // upload gambar baru
            $file = $req->file('gambar');
            $namaFile = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->storeAs('gambar_alat', $namaFile, 'public');

            $data['gambar'] = $namaFile;
        }

        $a->update($data);

        return redirect()->route('admin.alat')->with('success', 'Alat berhasil diupdate');
    }

    // KELOLA USER
    public function user()
    {
        $users = User::all();
        return view('admin.user', compact('users'));
    }

    public function storeUser(Request $req)
    {
        User::create([
            'name' => $req->name,
            'email' => $req->email,
            'password' => bcrypt($req->password),
            'role' => $req->role,
        ]);
        return back()->with('success', 'User Ditambah');
    }

    public function destroyUser($id)
    {
        User::destroy($id);
        return back()->with('success', 'Dihapus');
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit_user', compact('user'));
    }

    public function updateUser(Request $req, $id)
    {
        $u = User::findOrFail($id);
        $data = [
            'name' => $req->name,
            'email' => $req->email,
            'role' => $req->role,
        ];
        if ($req->password) {
            $data['password'] = bcrypt($req->password);
        }
        $u->update($data);
        return redirect()->route('admin.user')->with('success', 'User Diupdate');
    }

    // RIWAYAT PEMINJAMAN
     public function peminjaman()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->latest()->get();

        return view('admin.peminjaman', compact('peminjamans'));
    }

    public function destroyPeminjaman($id)
    {
        Peminjaman::destroy($id);
        return back()->with('success', 'Dihapus');
    }

    public function cetak()
    {
        $peminjamans = Peminjaman::with(['user', 'alat'])->get();
        return view('admin.cetak', compact('peminjamans'));
    }
}
