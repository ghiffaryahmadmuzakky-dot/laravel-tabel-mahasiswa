<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;

class MahasiswaController extends Controller
{
    public function index(){
        $mahasiswas = Mahasiswa::orderBy('nim', 'asc')->get();
        return view('mahasiswa.index', compact('mahasiswas'));
    }

    public function store(Request $request){
    $request->validate([
        'nim' => 'required|unique:mahasiswa,nim',
        'nama' => 'required',
        'fakultas' => 'required',
        'jurusan' => 'required',
        'kelamin' => 'required|in:P,L'
    ], [
        'nim.unique' => 'NIM'. $request->nim . 'sudah terdaftar',
        'kelamin.in' => 'Kelamin tidak valid'
    ]);
    Mahasiswa::create($request->all());
    return redirect('/')-> with('sukses', 'data berhasil disimpan');
    }
}
