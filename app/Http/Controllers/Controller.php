<?php

namespace App\Http\Controllers;

// Penting: Pastikan Model Marketing di-import agar bisa dipanggil
use App\Models\Marketing; 
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Mengambil jumlah total data di tabel marketings
        $totalMarketing = Marketing::count();

        // 2. Mengambil semua data marketing untuk ditampilkan di tabel
        $marketings = Marketing::all();

        // 3. Mengirim data ke file view: resources/views/dashboard/marketing.blade.php
        return view('dashboard.marketing', compact('totalMarketing', 'marketings'));
    }
}