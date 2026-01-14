<?php 
namespace App\Http\Controllers; 
use Illuminate\Http\Request; 
class MahasiswaController extends Controller 
{ public function index() 
{ 
$mahasiswa = [ 
['nama' => 'Zainal Nur Ali', 'nim' => '0702232107'], 
['nama' => 'Hafizh Fahriza', 'nim' => '0702232097'], 
['nama' => 'Rizky Khaliq', 'nim' => '0702232087'], 
['nama' => 'Satya', 'nim' => '0702232087'], 
['nama' => 'Ibra', 'nim' => '0702232087'], 
]; 
return view('mahasiswa.index', compact('mahasiswa')); 
} 
public function store(Request $request) 
{ 
return redirect()->route('mahasiswa.index'); 
} 
}
