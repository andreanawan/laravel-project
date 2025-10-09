<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Classroom;

class ClassroomController extends Controller
{
     public function index()
    {
    $classroom = classroom::all(); 
    return view('classroom', [
        'title' => 'classroom',
        'classroom' => $classroom
    ]);
    }
}
