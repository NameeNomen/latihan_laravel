<?php

namespace App\Http\Controllers;
use App\Models\matakuliah;
use Illuminate\Http\Request;

class matakuliah_controller extends Controller
{
    public function index() {
        $matkul =  matakuliah::all();                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    matakuliah::all();
        return view('matakuliah.index',compact('matkul'));
    }
    public function store(Request $request) {
        matakuliah::create(
            $request->only( 'mata_pelajaran',
        'semester',
        'nama_dosen',
        'sks')
        );
        return redirect()->back();
        
    }
}
