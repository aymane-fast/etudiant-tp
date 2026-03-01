<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;

class EtudiantController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $query = Student::with('classe');
        // if ($request->search){
        //     $query->where('nom','like','%'.$request->search.'%');
        // }
        // return response()->json($query->get());

        return Student::with('classe')->get();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'  => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students,email',
            'age' => 'required|integer',
        ]);
        $etudiant = Student::create($request->all());
        return response()->json($etudiant, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $etudiant = Student::with('classe')->findOrFail($id);
        return response()->json($etudiant);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'nom'  => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students,email,'.$id,
            'age' => 'required|integer',
        ]);
        $etudiant = Student::findOrFail($id);
        $etudiant->update($request->all());
        return response()->json($etudiant);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $etudiant = Student::findOrFail($id);
        $etudiant->delete();
        return response()->json(null, 204);
    }
}
