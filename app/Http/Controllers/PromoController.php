<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\hash;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;
use Illumintae\Support\Facades\Storage;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required|numeric|min:3',
            'discount' => 'required|numeric',
            'type' => 'required',

        ], [
            'promo_code.required' => 'Kode Promo harus diisi',
            'promo_code.numeric' => 'Kode Promo harus berupa angka',
            'promo_code.min' => 'Kode Promo minimal 3 karakter',
            'discount.required' => 'Diskon harus diisi',
            'discount.numeric' => 'Diskon harus berupa angka',
            'type.required' => 'Tipe harus diisi',
        ]);

        if($request->type == 'percent' && $request->discount > 100){
            return redirect()->back()->with('error', 'Gagal! , Diskon tidak boleh lebih dari 100%');
        }
        if($request->type == 'rupiah' && $request->discount < 1000){
            return redirect()->back()->with('error', 'Gagal! , Diskon minimal 1000');
        }
        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived' => 1,
        ]);
        if ($createData) {
            return redirect()->route('staff.promos.index')->with('success', 'Data berhasil disimpan');
        } else {
            return redirect()->back()->with('error', 'Gagal! , silahkan coba lagi');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Promo $promo, $id)
    {
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Promo $promo,$id)
    {
        $request->validate([
            'promo_code' => 'required|numeric|min:3',
            'discount' => 'required|numeric',
            'type' => 'required',

        ], [
            'promo_code.required' => 'Kode Promo harus diisi',
            'promo_code.numeric' => 'Kode Promo harus berupa angka',
            'promo_code.min' => 'Kode Promo minimal 3 karakter',
            'discount.required' => 'Diskon harus diisi',
            'discount.numeric' => 'Diskon harus berupa angka',
            'type.required' => 'Tipe harus diisi',
        ]);



        if($request->type == 'percent' && $request->discount > 100){
            return redirect()->back()->with('error', 'Gagal! , Diskon tidak boleh lebih dari 100%');
        }
        if($request->type == 'rupiah' && $request->discount < 1000){
            return redirect()->back()->with('error', 'Gagal! , Diskon minimal 1000');
        }

        $updateData = Promo::where('id', $id)->update([
           'promo_code' => $request->promo_code,
            'discount' => $request->discount,
            'type' => $request->type,
            'actived' => 1,
        ]);

        if ($updateData) {
            return redirect()->route('staff.promos.index')->with('success', 'Data berhasil disimpan');
        } else {
            return redirect()->back()->with('error', 'Gagal! , silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function patch($id)
    {
        $promo = Promo::find($id);
        $promo['actived'] = 0;
        $promo->save();
        if ($promo) {
            return redirect()->route('staff.promos.index')->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal! , silahkan coba lagi');
        }
    }

    public function destroy($id)
    {
        $promo = Promo::find($id)->delete();
        if ($promo) {
            return redirect()->route('staff.promos.index')->with('success', 'Data berhasil dihapus');
        } else {
            return redirect()->back()->with('error', 'Gagal! , silahkan coba lagi');
        }
    }

  
}
