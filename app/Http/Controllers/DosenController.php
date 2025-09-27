<?php

namespace App\Http\Controllers;

use App\Models\dosen;
//dosen mengarah ke file dosen.php
use Illuminate\Http\Request;

class DosenController extends Controller
{
   public function index(){
        $data =dosen::all();
        return view('dosen.index',compact('data'));
    }
    public function store(Request $request) {
        dosen::create(
            $request->only('nama','nid','MataKuliah')
        );
        return redirect()->back();

    }  //
    //edit
    public function edit($id)
    {
        $dsn = dosen::findOrFail($id);
        return view('dosen.edit', compact('dsn'));
            }

        //update
        public function update(Request $request, $id){
            $request->validate([
                'nama' => 'required',
                'nid'=> 'required',
                'MataKuliah'=> 'required'
            ]);
            $dsn = dosen::findOrFail($id);
            $dsn->update($request->only('nama','nim','MataKuliah'));
            return redirect()->route('dosen.index')->with('succes','data berhasil diupdate!');
        }

        //delete
         public function destroy($id){
            $dsn = dosen::findOrFail($id);
            $dsn->delete();

             return redirect()->route('dosen.index')->with('succes','data berhasil dihapus!');
         }



}
