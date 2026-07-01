<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lapangan;

class HomeController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::latest()->take(6)->get();

        $total = Lapangan::count();
        $baik = Lapangan::where('kondisi','Baik')->count();
        $perbaikan = Lapangan::where('kondisi','Perlu Perbaikan')->count();

        return view('home', compact(
            'lapangans',
            'total',
            'baik',
            'perbaikan'
        ));
    }

    public function lapangan()
    {
        $lapangans = Lapangan::all();
        return view('frontend.lapangan', compact('lapangans'));
    }

    public function detail($id)
    {
        $lapangan = Lapangan::findOrFail($id);
        return view('frontend.detail', compact('lapangan'));
    }

    public function sendContact(Request $request)
    {
        return back()->with('success','Pesan berhasil dikirim.');
    }
}