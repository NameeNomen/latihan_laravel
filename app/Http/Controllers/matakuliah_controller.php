<?php

namespace App\Http\Controllers;

use App\Models\matakuliah;
use Illuminate\Http\Request;

class matakuliah_controller extends Controller
{
    //
    public function index(){
        $data =MataKuliah::all();
        return view('MataKuliah.index',compact('data'));
    }
    public function store(Request $request) {
        MataKuliah::create(
            $request->only('MataKuliah','semester','NamaDosen','sks')
        );
        return redirect()->back();

    }
    //edit
    public function edit($id)
    {
        $matkul = MataKuliah::findOrFail($id);
        return view('MataKuliah.edit', compact('matkul'));
            }

        //update
        public function update(Request $request, $id){
            $request->validate([
                'MataKuliah' => 'required',
                'semester'=> 'required',
                'NamaDosen'=> 'required',
                'sks'=> 'required'
            ]);
            $matkul = MataKuliah::findOrFail($id);
            $matkul->update($request->only('MataKuliah','semester','NamaDosen','sks'));
            return redirect()->route('MataKuliah.index')->with('succes','data berhasil diupdate!');
        }

        //delete
         public function destroy($id){
            $matkul = MataKuliah::findOrFail($id);
            $matkul->delete();

             return redirect()->route('MataKuliah.index')->with('succes','data berhasil dihapus!');
         }


}
