<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

// Halaman Dashboard untuk melihat data
Route::get('/dashboard', function () {
    $data_transaksi = DB::table('transaksis')->latest()->get();
    return view('dashboard', ['semua_transaksi' => $data_transaksi]);
});

// Alamat untuk memproses simpan data
Route::post('/simpan-transaksi', function (Request $request) {
    DB::table('transaksis')->insert([
        'nama_barang' => $request->nama_barang,
        'jumlah'      => $request->jumlah,
        'status'      => $request->status,
        'created_at'  => now(),
        'updated_at'  => now(),
    ]);

    return redirect('/dashboard')->with('sukses', 'Data berhasil disimpan!');
});