<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index()
    {
    $Subject = Subject::all(); 
    return view('Subject', [
        'title' => 'Subject',
        'Subject' => $Subject
    ]);
    }
}
