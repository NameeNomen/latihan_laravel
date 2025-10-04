<?php

namespace App\Http\Controllers;

use App\Models\ruangan;
use Illuminate\Http\Request;

class ruanganController extends Controller
{
    //
    public function index(){
        $data =ruangan::all();
        return view('ruangan.index',compact('data'));
    }
    public function store(Request $request) {
        ruangan::create(
            $request->only('NamaRuangan','kapasitas')
        );
        return redirect()->back();

    }
    //edit
    public function edit($id)
    {
        $rgn = ruangan::findOrFail($id);
        return view('ruangan.edit', compact('rgn'));
            }

        //update
        public function update(Request $request, $id){
            $request->validate([
                'NamaRuangan' => 'required',
                'kapasitas'=> 'required'
            ]);
            $rgn = ruangan::findOrFail($id);
            $rgn->update($request->only('NamaRuangan','kapasitas'));
            return redirect()->route('ruangan.index')->with('succes','data berhasil diupdate!');
        }

        //delete
         public function destroy($id){
            $rgn = ruangan::findOrFail($id);
            $rgn->delete();

             return redirect()->route('ruangan.index')->with('succes','data berhasil dihapus!');
         }


}

