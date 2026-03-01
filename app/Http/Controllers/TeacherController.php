<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Matiere;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $teachers = Teacher::with('matieres')->get();
        $matieres = Matiere::withCount('students')->with('teachers')->get();
        return view('teachers.index', compact('teachers', 'matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $matieres = Matiere::all();
        return view('teachers.create', compact('matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:teachers,email|unique:users,email',
            'password' => 'required|string|min:6',
            'speciality' => 'required|string',
            'matiere_id' => 'required|array',
            'matiere_id.*' => 'exists:matieres,id',
        ]);

        // Create user account
        $user = \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'teacher',
        ]);

        // Create teacher record
        $teacher = Teacher::create(array_merge(
            $request->except(['matiere_id', 'password']),
            ['user_id' => $user->id]
        ));
        $teacher->matieres()->attach($request->matiere_id);
        
        return redirect()->route('teachers.index')->with('success', 'Enseignant créé avec succès. Email: ' . $request->email . ' | Mot de passe: ' . $request->password . ' (Communiquez ces identifiants à l\'enseignant)');
    }

    /**
     * Display the specified resource.
     */
    public function show(Teacher $teacher)
    {
        $teacher->load('matieres');
        return view('teachers.show', compact('teacher'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Teacher $teacher)
    {
        $teacher->load('matieres');
        $matieres = Matiere::all();
        return view('teachers.edit', compact('teacher', 'matieres'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'speciality' => 'required|string',
            'matiere_id' => 'required|array',
            'matiere_id.*' => 'exists:matieres,id',
        ]);

        $teacher->update($request->except('matiere_id'));
        $teacher->matieres()->sync($request->matiere_id);
        
        return redirect()->route('teachers.index')->with('success', 'Teacher updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Teacher deleted successfully.');
    }
}
