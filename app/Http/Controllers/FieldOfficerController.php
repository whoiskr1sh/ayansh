<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FieldOfficerController extends Controller
{
    public function index()
    {
        return view('field-officer.index');
    }
}
