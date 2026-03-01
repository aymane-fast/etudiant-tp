@extends('layouts.app')

@section('title', $teacher->name)
@section('header', $teacher->name)
@section('subheader', 'Fiche enseignant')

@section('actions')
    <a href="{{ route('teachers.edit', $teacher->id) }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
        </svg>
        Modifier
    </a>
    <a href="{{ route('teachers.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-xl shadow-sm">
        ← Retour
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Info Card --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <div class="flex flex-col items-center text-center mb-6">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center text-3xl font-bold text-emerald-600 mb-3">
                {{ strtoupper(substr($teacher->name,0,1)) }}
            </div>
            <h2 class="text-xl font-bold text-slate-900">{{ $teacher->name }}</h2>
            <span class="mt-1 px-3 py-0.5 bg-violet-50 text-violet-700 text-xs font-semibold rounded-full">
                {{ $teacher->speciality }}
            </span>
        </div>
        <dl class="space-y-3 text-sm">
            <div class="flex justify-between">
                <dt class="text-slate-500">Email</dt>
                <dd class="font-medium text-slate-800 truncate max-w-[160px]">{{ $teacher->email }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">ID</dt>
                <dd class="font-mono text-xs text-slate-400">#{{ $teacher->id }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-slate-500">Matières</dt>
                <dd class="font-bold text-slate-700">{{ $teacher->matieres->count() }}</dd>
            </div>
        </dl>
    </div>

    {{-- Matières Card --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-4">Matières Enseignées</h3>
        @forelse($teacher->matieres as $matiere)
        <div class="flex items-center justify-between p-4 bg-slate-50 rounded-xl border border-slate-100 mb-3">
            <div>
                <p class="font-semibold text-slate-700">{{ $matiere->nom }}</p>
            </div>
            <span class="inline-flex items-center justify-center w-10 h-10 bg-amber-100 text-amber-700 text-sm font-bold rounded-lg">
                {{ $matiere->coefficient }}
            </span>
        </div>
        @empty
        <p class="text-slate-400 text-sm">Aucune matière assignée.</p>
        @endforelse
    </div>
</div>
@endsection
