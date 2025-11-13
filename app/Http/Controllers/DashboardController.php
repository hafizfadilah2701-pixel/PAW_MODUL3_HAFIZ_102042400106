<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // ================2================
        // - Set timezone ke Asia/Jakarta
        date_default_timezone_set('Asia/Jakarta');

        // - Buat variabel nama, jam, waktu
        $nama = "Hafiz"; // Ganti dengan nama Anda jika perlu
        $jam = date('H'); // Mendapatkan jam dalam format 24 jam (mis: 14)

        // - Tentukan $salam berdasarkan jam (pagi, siang, sore, malam)
        if ($jam >= 5 && $jam < 11) {
            $salam = "Selamat Pagi";
        } elseif ($jam >= 11 && $jam < 15) {
            $salam = "Selamat Siang";
        } elseif ($jam >= 15 && $jam < 18) {
            $salam = "Selamat Sore";
        } else {
            $salam = "Selamat Malam";
        }

        // - Panggil fungsi getTanggal()
        $tanggal = $this->getTanggal();

        // - Kirim data ke view 'dashboard'
        return view('dashboard', [
            'nama_user' => $nama,
            'salam_user' => $salam,
            'tanggal_user' => $tanggal
        ]);
    }

    private function getTanggal()
    {
        // ================3================
        // - Kembalikan tanggal sekarang dalam format dd-mm-yyyy
        return date('d-m-Y');
    }
}