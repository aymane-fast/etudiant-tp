<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Classe;
use Illuminate\Http\Request;
use App\Models\Matiere;
use Barryvdh\DomPDF\Facade\Pdf;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Student::with('classe', 'matieres');
        $classes = Classe::withCount('students')->get();
        $matieres = Matiere::withCount('students')->get();
        
        if ($request->search){
            $query->where('nom','like','%'.$request->search.'%');
        }

        if ($request->sort){
            $query->orderBy($request->sort);
        }

        if ($request->class_id){
            $query->where('classe_id', $request->class_id);
        }

        if ($request->admitted == 1){
            $query->admis();
        }
        
        // $etudiants=$query->withTrashed()->get();
        $etudiants = $query->paginate(15)->withQueryString();
        return view('students.index', compact('etudiants','classes','matieres'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = Classe::all();
        $matieres = Matiere::all();
        return view('students.create',compact('classes','matieres'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nom'  => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students,email|unique:users,email',
            'age' => 'required|integer',
            'password' => 'required|string|min:6',
            'matiere_id' => 'required|array',
            'matiere_id.*' => 'exists:matieres,id',
            'note.*' => 'nullable|numeric|min:0|max:20',
        ]);

        // Create user account
        $user = \App\Models\User::create([
            'name' => $request->nom . ' ' . $request->prenom,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role' => 'student',
        ]);

        // Create student record
        $student = Student::create(array_merge(
            $request->except(['matiere_id', 'note', 'password']),
            ['user_id' => $user->id]
        ));
        
        // Attach matieres with notes
        $syncData = [];
        foreach ($request->matiere_id as $matiereId) {
            $syncData[$matiereId] = ['note' => $request->note[$matiereId] ?? null];
        }

        $student->matieres()->attach($syncData);
        
        return redirect()->route('students.index')->with('success', 'Étudiant créé avec succès. Email: ' . $request->email . ' | Mot de passe: ' . $request->password . ' (Communiquez ces identifiants à l\'étudiant)'); 
    }

    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        $user = auth()->user();
        
        // Students can only view their own profile
        if ($user->isStudent() && $user->student->id !== $student->id) {
            abort(403, 'Vous ne pouvez voir que votre propre profil.');
        }
        
        $student->load('matieres', 'classe');
        return view('students.show', compact('student'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        $student->load('matieres');
        $classes = Classe::all();
        $matieres = Matiere::all();
        return view('students.edit', compact('student','matieres','classes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'nom'  => 'required',
            'prenom' => 'required',
            'email' => 'required|email|unique:students,email,'.$student->id,
            'age' => 'required|integer',
            'matiere_id' => 'required|array',
            'matiere_id.*' => 'exists:matieres,id',
            'note.*' => 'nullable|numeric|min:0|max:20',
        ]);
        
        $student->update($request->except(['matiere_id', 'note']));
        
        // Sync matieres with notes
        $syncData = [];
        foreach ($request->matiere_id as $matiereId) {
            $syncData[$matiereId] = ['note' => $request->note[$matiereId] ?? null];
        }
        $student->matieres()->sync($syncData);
        
        return redirect()->route('students.index')->with('success','Student updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        // Student::destroy($student->id);
        
        $etudiant = Student::findOrFail($student->id);
        $etudiant->delete();
        return redirect()->route('students.index')->with('success','Student deleted successfully');
    }

    public function showDeleted(){
        $etudiants = Student::onlyTrashed()->get();
        return view('students.showDeleted', compact('etudiants'));
    }

    public function restore($id){
        $etudiant = Student::withTrashed()->findOrFail($id);
        $etudiant->restore();
        return redirect()->route('students.index')->with('success','Student restored successfully');
    }

    public function classement(){
        $students = Student::with('matieres', 'classe')->get();
        
        // Calculate moyenne for each student and add it to the student object
        $students = $students->map(function($student) {
            $student->average = $student->moyenne();
            return $student;
        })->filter(function($student) {
            return $student->average !== null; // Remove students with no grades
        })->sortByDesc('average')
        ->values(); // Reset keys after sorting
        
        return view('students.classement', compact('students'));
    }

    /**
     * Export student grade report as PDF
     */
    public function exportReleve(Student $student)
    {
        $student->load('matieres', 'classe');
        $moyenne = $student->moyenne();
        $mention = $student->getMention($moyenne);
        
        $pdf = Pdf::loadView('students.releve-pdf', compact('student', 'moyenne', 'mention'));
        
        return $pdf->download('releve-notes-' . $student->nom . '-' . $student->prenom . '.pdf');
    }
}
