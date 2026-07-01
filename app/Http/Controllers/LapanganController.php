<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lapangan;
use Barryvdh\DomPDF\Facade\Pdf;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::all();
        return view('lapangan.index', compact('lapangans'));
    }

    public function create()
    {
        return view('lapangan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_lapangan' => 'required|unique:lapangans,id_lapangan',
            'gambar' => 'required|image|mimes:jpg,jpeg,png',
            'nama_lapangan' => 'required',
            'jenis' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required'
        ]);

        $gambar = '';

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $gambar = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $gambar);
        }

        Lapangan::create([
            'id_lapangan' => $request->id_lapangan,
            'gambar' => $gambar,
            'nama_lapangan' => $request->nama_lapangan,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
            'kondisi' => $request->kondisi
        ]);

        return redirect('/lapangan');
    }

    public function edit($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        return view('lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_lapangan' => 'required',
            'nama_lapangan' => 'required',
            'jenis' => 'required',
            'lokasi' => 'required',
            'kondisi' => 'required'
        ]);

        $lapangan = Lapangan::findOrFail($id);

        $data = [
            'id_lapangan' => $request->id_lapangan,
            'nama_lapangan' => $request->nama_lapangan,
            'jenis' => $request->jenis,
            'lokasi' => $request->lokasi,
            'kondisi' => $request->kondisi
        ];

        if($request->hasFile('gambar')){
            $file = $request->file('gambar');
            $gambar = time().'_'.$file->getClientOriginalName();
            $file->move(public_path('uploads'), $gambar);
            $data['gambar'] = $gambar;
        }

        $lapangan->update($data);

        return redirect('/lapangan');
    }

    public function delete($id)
    {
        Lapangan::findOrFail($id)->delete();
        return redirect('/lapangan');
    }
    public function pdf(){
    $lapangans = Lapangan::all();
    $pdf = Pdf::loadView('lapangan.pdf', compact('lapangans'));
    return $pdf->download('data-lapangan.pdf');
    }
}