<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DoctorController extends Controller
{
    $doctor = Doctor::with('doctors')->get();
    return view ('doctor.index', compact('Doctors'));
}
