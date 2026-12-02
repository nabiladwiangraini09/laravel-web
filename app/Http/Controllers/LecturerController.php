<?php

namespace App\Http\Controllers;

use App\Models\Lecturer;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index()
    {
        $lecturers = Lecturer::latest()->get();

        return view('lecturer.index', [
            'title' => 'Lecturer',
            'lecturers' => $lecturers,
        ]);
    }

    public function create()
    {
        return view('lecturer.create', [
            'title' => 'Lecturer',
        ]);
    }

    public function store(Request $request)
    {
        //
    }

    public function show(Lecturer $lecturer)
    {
        //
    }

    public function edit(Lecturer $lecturer)
    {
        //
    }

    public function update(Request $request, Lecturer $lecturer)
    {
        //
    }

    public function destroy(Lecturer $lecturer)
    {
        //
    }
}