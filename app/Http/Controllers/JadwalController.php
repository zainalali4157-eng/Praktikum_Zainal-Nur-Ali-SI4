<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class JadwalController extends Controller
{
public function index()
{
$jadwal = [
['mata_kuliah' => 'Pemrograman Berbasis Web Lanjutan', 'waktu' => '12:00 - 10:30'],
['mata_kuliah' => 'Jaringan Komunikasi Dasar', 'waktu' => '12:00 - 13:30'],
['mata_kuliah' => 'Big Data', 'waktu' => '13:30 - 15:00'],
];

return view('jadwal.index', compact('jadwal'));
}
}
