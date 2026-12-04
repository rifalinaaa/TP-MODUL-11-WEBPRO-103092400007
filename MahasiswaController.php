<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function simpan(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nim' => 'required'
        ]);

        $request->session()->put('nama', $request->nama);
        $request->session()->put('nim', $request->nim);

        return redirect('/hasil');
    }

    public function hasil(Request $request)
    {
        $nama = $request->session()->get('nama');
        $nim = $request->session()->get('nim');

        return view('hasil', compact('nama', 'nim'));
    }
}
