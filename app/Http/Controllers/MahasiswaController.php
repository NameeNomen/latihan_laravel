<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Kelas;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    // $data =Mahasiswa::all();
        // return view('mahasiswa.index',compact('data'));
    public function index(){
        $data =Mahasiswa::with('kelas')->get();
        $kelas =Kelas::all();
        return view('mahasiswa.index',compact('data','kelas'));
    }
    public function store(Request $request) 
    {

        $request->validate([
            'nama'=> 'required|string|max:225',
            'nim'=>'required|string|max:50|unique:mahasiswa,nim',
            'kelas_id' => 'required|exists:kelas,id',
        ]);

        Mahasiswa::create([
            'nama'=> $request->nama,
            'nim'=>$request->nim,
            'kelas_id'=>$request->kelas_id
       ]);
        return redirect()->back()->with('succes','Data mahasiswa berhasil ditambahkan');

    }
    //edit
    public function edit($id)
    {
        $mhs = Mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('mhs'));
            }

        //update
        public function update(Request $request, $id){
            $request->validate([
                'nama' => 'required',
                'nim'=> 'required'
            ]);
            $mhs = Mahasiswa::findOrFail($id);
            $mhs->update($request->only('nama','nim'));
            return redirect()->route('mahasiswa.index')->with('succes','data berhasil diupdate!');
        }

        //delete
         public function destroy($id){
            $mhs = Mahasiswa::findOrFail($id);
            $mhs->delete();

             return redirect()->route('mahasiswa.index')->with('succes','data berhasil dihapus!');
         }


}

