@extends('layouts.app')

@section('title', $student->prenom . ' ' . $student->nom)
@section('header', $student->prenom . ' ' . $student->nom)
@section('subheader', 'Fiche étudiant détaillée')

@section('actions')
    @if(auth()->user()->isAdmin() || auth()->user()->isTeacher())
    <a href="{{ route('students.releve', $student->id) }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-xl shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
        </svg>
        Export PDF
    </a>
    <a href="{{ route('students.edit', $student->id) }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
        </svg>
        Modifier
    </a>
    @endif
    <a href="{{ route('students.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-xl shadow-sm">
        ← Retour
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info Card --}}
    <div class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <div class="flex flex-col items-center text-center mb-6">
                <div class="w-20 h-20 bg-indigo-100 rounded-full flex items-center justify-center text-3xl font-bold text-indigo-600 mb-3">
                    {{ strtoupper(substr($student->prenom,0,1)) }}{{ strtoupper(substr($student->nom,0,1)) }}
                </div>
                <h2 class="text-xl font-bold text-slate-900">{{ $student->prenom }} {{ $student->nom }}</h2>
                <span class="mt-1 px-3 py-0.5 bg-indigo-50 text-indigo-700 text-xs font-semibold rounded-full">
                    {{ $student->classe->nom ?? '—' }}
                </span>
            </div>
            <dl class="space-y-3 text-sm">
                <div class="flex justify-between">
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium text-slate-800 truncate max-w-[160px]">{{ $student->email }}</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">Âge</dt>
                    <dd class="font-medium text-slate-800">{{ $student->age }} ans</dd>
                </div>
                <div class="flex justify-between">
                    <dt class="text-slate-500">ID</dt>
                    <dd class="font-mono text-xs text-slate-400">#{{ $student->id }}</dd>
                </div>
            </dl>

            @php $moyenne = $student->moyenne(); @endphp
            <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                <p class="text-xs text-slate-500 mb-1 uppercase font-semibold tracking-wide">Moyenne Générale</p>
                <p class="text-4xl font-extrabold {{ $moyenne >= 10 ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ number_format($moyenne, 2) }}
                </p>
                <p class="text-sm text-slate-400 mt-0.5">/ 20</p>
                @if($moyenne >= 10)
                <span class="mt-2 inline-block px-3 py-1 bg-emerald-100 text-emerald-700 text-xs font-bold rounded-full">✓ Admis</span>
                @else
                <span class="mt-2 inline-block px-3 py-1 bg-red-100 text-red-700 text-xs font-bold rounded-full">✗ Ajourné</span>
                @endif
            </div>
        </div>
    </div>

    {{-- Matières --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">Notes par Matière</h3>
            @forelse($student->matieres as $matiere)
            @php $note = $matiere->pivot->note; @endphp
            <div class="mb-3">
                <div class="flex justify-between items-center mb-1.5">
                    <div>
                        <span class="font-medium text-slate-700">{{ $matiere->nom }}</span>
                        <span class="text-xs text-slate-400 ml-2">Coef. {{ $matiere->coefficient }}</span>
                    </div>
                    <span class="text-sm font-bold {{ $note >= 10 ? 'text-emerald-600' : 'text-red-500' }}">
                        {{ $note ?? '—' }} / 20
                    </span>
                </div>
                @if($note !== null)
                <div class="w-full bg-slate-100 rounded-full h-2">
                    <div class="h-2 rounded-full {{ $note >= 10 ? 'bg-emerald-500' : 'bg-red-400' }}"
                         style="width: {{ min(($note/20)*100, 100) }}%"></div>
                </div>
                @endif
            </div>
            @empty
            <p class="text-slate-400 text-sm">Aucune matière inscrite.</p>
            @endforelse
        </div>
    </div>
</div>

@endsection
