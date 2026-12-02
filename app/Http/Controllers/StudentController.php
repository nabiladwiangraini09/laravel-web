<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller 
{
    /**
     * Display a listing of the resource.
     */
   
    public function index()
    {

         return view('student.index',[  

            'title' => 'Student',

            'students' => Student::orderByDesc('id')->paginate(100),
            

            ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         return view('student.create', ['title' => 'Create Students']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
   
       $validated = $request->validate([
        'name' =>  'required',
        'nim' => ['required', 'numeric', 'digits:12', Rule::unique('students', 'nim')],
    ],[
        'name.required' =>'Nama wajib di input',
        'nim.required' =>'NIM wajib di input',
        'nim.numeric' =>'NIM wajib berupa angka',
        'nim.digits' =>'NIM wajib 12 digit',
        'nim.unique' =>'NIM sudah terdaftar.',
    ]);
    
    
    Student::create($validated);
    return redirect()->route('student.index')->with('success', 'Data berhasil ditambahkan');
    
    }
    

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }
    public function edit(Student $student)
    {
                return view('student.edit',[  

            'title' => 'Edit Student',

            'student'=> $student

            ]);
    }
    

    /**
     * Update the specified resource in storage.
     */

    public function update(Request $request, Student $student)
    {
        $nimRules = ['required', 'numeric', 'digits:12'];

        if ($request->input('nim') !== $student->nim) {
            $nimRules[] = Rule::unique('students', 'nim')->ignore($student->id);
        }

        $validated = $request->validate([
        'name' =>  'required',
        'nim' => $nimRules,
    ],[
        'name.required' =>'Nama wajib di input',
        'nim.required' =>'NIM wajib di input',
        'nim.numeric' =>'NIM wajib berupa angka',
        'nim.digits' =>'NIM wajib 12 digit',
        'nim.unique' =>'NIM sudah terdaftar.',
    ]);
    

    $student->update($validated);
    return redirect()->route('student.index')->with('success', 'Data berhasil diubah');
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
    $student->delete();
    return redirect()->route('student.index')->with('success', 'Data mahasiswa berhasil dihapus!');
}
    }
