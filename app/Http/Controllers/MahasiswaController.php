<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $katakunci = $request->cari;
        $query = Mahasiswa::with('prodi');
        if (strlen($katakunci)){
            $query->where('nim', 'like', "%". $katakunci . "%")
                  ->orWhere('nama', 'like', "%". $katakunci . "%");
        }
        $data_mahasiswa = $query->paginate(5)->withQueryString();
        return view('mahasiswa.index', compact('data_mahasiswa'));
    }

    public function create()
    {
        $list_prodi = Prodi::all();
        return view('mahasiswa.create', compact('list_prodi'));
    }

    // 2. Method untuk menangkap data form dan menyimpannya
    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|numeric|unique:mahasiswas,nim',
            'nama' => 'required|min:3',
            'semester' => 'required|numeric|min:1|max:14',
            'foto' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($request->hasFile('foto')){
            $file = $request->file('foto');
            $nama_foto = $request->nim . "_" . time() . "." . $file->getClientOriginalExtension();
            $file->storeAs('fotos', $nama_foto, 'public');
        }
        // Masukkan data ke database menggunakan Model
        Mahasiswa::create([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'semester' => $request->semester,
            'foto' => $nama_foto
        ]);

        // Setelah berhasil disimpan, kembalikan user ke halaman daftar mahasiswa
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil ditambahkan dengan foto!');
    }

    // 3. Method untuk mencari data dan menampilkannya di form edit
    public function edit($id)
    {
        // Cari mahasiswa berdasarkan ID. Jika tidak ketemu, munculkan error 404.
        $mahasiswa = Mahasiswa::findOrFail($id); 
        $list_prodi = Prodi::all();
        
        return view('mahasiswa.edit', compact('mahasiswa', 'list_prodi'));
    }

    // 4. Method untuk menimpa data lama dengan data baru
    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nim' => 'required|numeric|unique:mahasiswas,nim,'. $id,
            'nama' => 'required|min:3',
            'semester' => 'required|numeric|min:1|max:14',
            'prodi_id' => 'required|exists:prodis,id'

        ]);

        $nama_foto = $mahasiswa->foto;

        if($request->hasFile('foto')){
            if($mahasiswa->foto != null){
                Storage::disk('public')->delete('fotos_mahasiswa/' . $mahasiswa->foto);
            }

            $file = $request->file('foto');
            $name_foto = $request->nim . "_" . time() . "." . $file->getClientOriginalExtension();
            $file->storeAs('fotos_mahasiswa', $nama_foto, 'public');
        }

        $mahasiswa = Mahasiswa::findOrFail($id);
        
        // Lakukan update data
        $mahasiswa->update([
            'nim' => $request->nim,
            'nama' => $request->nama,
            'prodi_id' => $request->prodi_id,
            'semester' => $request->semester,
            'foto' => $nama_foto ?? $mahasiswa->foto, // Jika ada foto baru, gunakan itu. Kalau tidak, tetap pakai yang lama
        ]);

        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil diupdate!');
    }

    // 5. Method untuk menghapus data dari database
    public function destroy($id)
    {
        // Cari data mahasiswa
        $mahasiswa = Mahasiswa::findOrFail($id);

        if($mahasiswa->foto != null){
            Storage::disk('public')->delete('fotos_mahasiswa/' . $mahasiswa->foto);
        }
        
        // Hapus data tersebut
        $mahasiswa->delete();

        // Kembalikan ke halaman daftar mahasiswa
        return redirect('/mahasiswa')->with('success', 'Data mahasiswa berhasil dihapus!');
    }

    public function cetakPdf()
    {
        // 1. Ambil semua data mahasiswa dari database
        $data_mahasiswa = Mahasiswa::all();

        // 2. Siapkan file tampilan khusus untuk cetak PDF (kita buat setelah ini)
        $pdf = Pdf::loadView('mahasiswa.pdf', compact('data_mahasiswa'));

        // 3. Perintahkan untuk langsung mengunduh filenya dengan nama tertentu
        return $pdf->download('Laporan_Mahasiswa_UNISKA.pdf');
    }
}
