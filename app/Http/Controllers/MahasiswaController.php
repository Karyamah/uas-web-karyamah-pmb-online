<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\Dosen;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MahasiswaExport;
use App\Imports\MahasiswaImport;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with(['prodi','dosen'])->paginate(10);
        return view('mahasiswas.index', compact('mahasiswas'));
    }

    public function create()
    {
        $prodis = Prodi::all();
        $dosens = Dosen::all();
        return view('mahasiswas.create', compact('prodis','dosens'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas,nim',
            'nama' => 'required',
            'angkatan' => 'required',
            'prodi_id' => 'required|exists:prodis,id',
            'dosen_id' => 'required|exists:dosens,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        Mahasiswa::create($validated);

        return redirect()->route('mahasiswas.index')->with('success', 'Mahasiswa berhasil ditambahkan');
    }

    public function show(Mahasiswa $mahasiswa)
    {
        return view('mahasiswas.show', compact('mahasiswa'));
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $prodis = Prodi::all();
        $dosens = Dosen::all();
        return view('mahasiswas.edit', compact('mahasiswa','prodis','dosens'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $validated = $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama' => 'required',
            'angkatan' => 'required',
            'prodi_id' => 'required|exists:prodis,id',
            'dosen_id' => 'required|exists:dosens,id',
            'foto' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('mahasiswa', 'public');
        }

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswas.index')->with('success', 'Mahasiswa berhasil diupdate');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();
        return redirect()->route('mahasiswas.index')->with('success', 'Mahasiswa berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(new MahasiswaExport, 'data_mahasiswa.xlsx');
    }

    public function exportPdf()
    {
        $mahasiswas = Mahasiswa::with(['prodi','dosen'])->get();
        $pdf = Pdf::loadView('mahasiswas.pdf', compact('mahasiswas'));
        return $pdf->download('data_mahasiswa.pdf');
    }

    public function importExcel(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls'
        ]);

        Excel::import(new MahasiswaImport, $request->file('file'));

        return redirect()->route('mahasiswas.index')->with('success', 'Data mahasiswa berhasil diimport!');
    }

    public function statistik()
    {
        $angkatanStat = Mahasiswa::select('angkatan')
            ->groupBy('angkatan')
            ->selectRaw('angkatan, COUNT(*) as total')
            ->get();

        $prodiStat = Mahasiswa::with('prodi')
            ->select('prodi_id')
            ->groupBy('prodi_id')
            ->selectRaw('prodi_id, COUNT(*) as total')
            ->get();

        $dosenStat = Mahasiswa::with('dosen')
            ->select('dosen_id')
            ->groupBy('dosen_id')
            ->selectRaw('dosen_id, COUNT(*) as total')
            ->get();

        $prodis = Prodi::all();
        $angkatanList = Mahasiswa::select('angkatan')->distinct()->pluck('angkatan');

        return view('mahasiswas.statistik', compact(
            'angkatanStat','prodiStat','dosenStat','prodis','angkatanList'
        ));
    }

    public function filterStatistik(Request $request)
    {
        $prodi_id = $request->input('prodi_id');
        $angkatan = $request->input('angkatan');

        $query = Mahasiswa::query();

        if ($prodi_id) {
            $query->where('prodi_id', $prodi_id);
        }

        if ($angkatan) {
            $query->where('angkatan', $angkatan);
        }

        $angkatanStat = $query->select('angkatan')
            ->groupBy('angkatan')
            ->selectRaw('angkatan, COUNT(*) as total')
            ->get();

        $prodiStat = $query->with('prodi')
            ->select('prodi_id')
            ->groupBy('prodi_id')
            ->selectRaw('prodi_id, COUNT(*) as total')
            ->get();

        $dosenStat = $query->with('dosen')
            ->select('dosen_id')
            ->groupBy('dosen_id')
            ->selectRaw('dosen_id, COUNT(*) as total')
            ->get();

        $prodis = Prodi::all();
        $angkatanList = Mahasiswa::select('angkatan')->distinct()->pluck('angkatan');

        return view('mahasiswas.statistik', compact(
            'angkatanStat','prodiStat','dosenStat','prodis','angkatanList','prodi_id','angkatan'
        ));
    }

    public function exportStatistikPdf()
    {
        $angkatanStat = Mahasiswa::select('angkatan')
            ->groupBy('angkatan')
            ->selectRaw('angkatan, COUNT(*) as total')
            ->get();

        $prodiStat = Mahasiswa::with('prodi')
            ->select('prodi_id')
            ->groupBy('prodi_id')
            ->selectRaw('prodi_id, COUNT(*) as total')
            ->get();

        $dosenStat = Mahasiswa::with('dosen')
            ->select('dosen_id')
            ->groupBy('dosen_id')
            ->selectRaw('dosen_id, COUNT(*) as total')
            ->get();

        $pdf = Pdf::loadView('mahasiswas.statistik_pdf', compact(
            'angkatanStat','prodiStat','dosenStat'
        ));

        return $pdf->download('statistik_mahasiswa.pdf');
    }

    public function exportChartsPdf(Request $request)
    {
        $angkatanImg = $request->angkatan;
        $prodiImg = $request->prodi;
        $dosenImg = $request->dosen;

        $pdf = Pdf::loadView('mahasiswas.charts_pdf', compact('angkatanImg','prodiImg','dosenImg'));
        return $pdf->download('grafik_statistik.pdf');
    }
}