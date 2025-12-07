<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Progdi;
use App\Models\Pribadi;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        // Data untuk tabel mahasiswa
        $mahasiswa = DB::table('pribadis')
            ->select(
                'pribadis.id_pribadi',
                'pribadis.nama_mahasiswa',
                'mahasiswas.id_pri',
                'mahasiswas.id_pro',
                'mahasiswas.nim',
                'mahasiswas.status',
                'mahasiswas.id',
                'progdis.nm_fakultas',
                'progdis.nm_progdi'
            )
            ->leftJoin('mahasiswas', 'pribadis.id_pribadi', '=', 'mahasiswas.id_pri')
            ->leftJoin('progdis', 'mahasiswas.id_pro', '=', 'progdis.id_progdi')
            ->orderBy('pribadis.id_pribadi', 'desc')
            ->paginate(5);

        // Data grafik
        $jumlahCalon = DB::table('mahasiswas')->count();
        $daftarUlang = DB::table('mahasiswas')->where('status', 'Daftar Ulang')->count();

        $data = [
            'labels' => ['Jumlah Calon', 'Daftar Ulang'],
            'data' => [$jumlahCalon, $daftarUlang]
        ];

        return view('mahasiswa.index', compact('mahasiswa', 'data'));
    }

    public function daftar($id_pribadi)
    {
        // menggunakan first() agar tidak perlu foreach
        $pribadi = DB::table('pribadis')->where('id_pribadi', $id_pribadi)->first();
        $progdi = Progdi::all();

        return view('mahasiswa.daftar', compact('pribadi', 'progdi'));
    }

    public function store(Request $request)
    {
        DB::table('mahasiswas')->insert([
            'nim' => $request->nim,
            'id_pri' => $request->id_pribadi,
            'id_pro' => $request->id_progdi,
            'status' => 'Daftar Ulang'
        ]);

        return redirect()->route('mahasiswa.index')->with('success', 'Data Mahasiswa Baru Berhasil Disimpan.');
    }

    public function search(Request $request)
    {
        $keyword = $request->search;

        $pribadi = DB::table('pribadis')
            ->leftJoin('mahasiswas', 'pribadis.id_pribadi', '=', 'mahasiswas.id_pri')
            ->select(
                'pribadis.id_pribadi',
                'pribadis.nik',
                'pribadis.tempat_lahir',
                'pribadis.tanggal_lahir',
                'pribadis.nama_mahasiswa',
                'mahasiswas.nim'
            )
            ->where('pribadis.nama_mahasiswa', 'like', "%" . $keyword . "%")
            ->get();

        return view('mahasiswa.search', compact('pribadi'))->with('i', (request()->input('page', 1) - 1) * 5);
    }
}
