@extends('layouts.app')

@section('title', 'Dashboard Enseignant')
@section('header', 'Tableau de Bord Enseignant')
@section('subheader', 'Bienvenue {{ $teacher->name }}')

@section('content')

{{-- ─── Stats Cards ─── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 gap-5 mb-8">
    <div class="bg-white rounded-2xl border border-indigo-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-indigo-100 text-indigo-600 rounded-xl p-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
            <span class="text-xs font-semibold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-full">Total</span>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ $matieres->count() }}</p>
        <p class="text-sm text-slate-500 mt-1">Matières Enseignées</p>
    </div>

    <div class="bg-white rounded-2xl border border-emerald-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-emerald-100 text-emerald-600 rounded-xl p-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <span class="text-xs font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-full">Total</span>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ $students->count() }}</p>
        <p class="text-sm text-slate-500 mt-1">Étudiants</p>
    </div>
</div>

{{-- ─── Matieres List ─── --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6 mb-6">
    <h2 class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
        </svg>
        Mes Matières
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($matieres as $matiere)
        <div class="bg-gradient-to-br from-indigo-50 to-violet-50 rounded-xl border border-indigo-100 p-4">
            <h3 class="font-semibold text-slate-800 mb-1">{{ $matiere->nom }}</h3>
            <p class="text-sm text-slate-600">Coefficient: <span class="font-medium text-indigo-600">{{ $matiere->coefficient }}</span></p>
        </div>
        @endforeach
    </div>
</div>

{{-- ─── Students List ─── --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <h2 class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        Mes Étudiants
    </h2>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Nom</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Prénom</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Classe</th>
                    <th class="text-left py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Âge</th>
                    <th class="text-right py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($students as $student)
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 text-sm font-medium text-slate-800">{{ $student->nom }}</td>
                    <td class="py-3 px-4 text-sm text-slate-700">{{ $student->prenom }}</td>
                    <td class="py-3 px-4">
                        <span class="text-xs bg-violet-100 text-violet-700 px-2 py-1 rounded-full font-medium">
                            {{ $student->classe->nom ?? 'N/A' }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-sm text-slate-600">{{ $student->age }} ans</td>
                    <td class="py-3 px-4 text-right">
                        <a href="{{ route('students.show', $student) }}" 
                           class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-700 text-sm font-medium">
                            Voir
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
