<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Barang;
use App\Http\Requests\BarangRequest;
use Illuminate\Support\Facades\File;

class BarangController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $barang = Barang::all();
        return view('barang.index', compact('barang'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return redirect()->route('barang.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BarangRequest $request)
    {
        $data = $request->validated();

        $image = $request->hasFile('image');
        $imageName = time().'.'.$request->image->extension();
        $data->image->move(public_path('storage/barang'),$image);
        $request['image'] = 'storage/barang/' .  $imageName;

        Barang::create($data);
        return redirect()->route('barang.index')->with('success', 'Berhasil di buat');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $data = Barang::findOrFail($id);
        return view('barang.show' , compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data = Barang::findOrFail($id);
        return view('barang.edit', compact('data'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BarangRequest $request, string $id)
    {
        $data = $request->validated();

        $image = $request->hasFile('image');
        $imageName = time().'.'.$request->image->getExtension();
        $request->image->move(public_path('storage/barang'),$image);
        $data['image'] = 'storage/barang/' .  $imageName;

        $baru = Barang::update($data);
        return view('barang.index', compact('baru'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $barang  =  Barang::findOrFail($id);

        if($barang->image && File::exists(public_path($barang->image))){
            File::delete(public_path($barang->image));
        }
        $barang->delete();
        return redirect()->route('barang.index')->with('success', 'data berhasil di hapus');
    }
}
