<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfilController extends Controller
{
   public function index()
    {
         $data = [
            'nama' => 'Andrean Awan Neysa',
            'Asal' => 'Surakarta',
            'sekolah' => 'SMK RADEN UMAR SAID',
            'kelas' => 'XI PPLG 2',
        ];
        return view('profil', $data, [
            'title' => "profil"
        ]);
    }
}