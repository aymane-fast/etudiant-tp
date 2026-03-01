@extends('layouts.app')

@section('title', 'Étudiants Archivés')
@section('header', 'Étudiants Archivés')
@section('subheader', 'Restaurez des étudiants précédemment supprimés')

@section('actions')
    <a href="{{ route('students.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-xl shadow-sm">
        ← Retour aux étudiants
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3">#</th>
                    <th class="px-4 py-3">Classe</th>
                    <th class="px-4 py-3">Nom</th>
                    <th class="px-4 py-3">Prénom</th>
                    <th class="px-4 py-3">Email</th>
                    <th class="px-4 py-3">Âge</th>
                    <th class="px-4 py-3 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse ($etudiants as $student)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 text-slate-400 font-mono text-xs">{{ $student->id }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-0.5 bg-slate-100 text-slate-600 text-xs font-medium rounded-full">
                            {{ $student->classe->nom ?? '—' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $student->nom }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $student->prenom }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $student->email }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $student->age }} ans</td>
                    <td class="px-4 py-3 text-right">
                        <a href="{{ route('students.restore', $student->id) }}"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-lg">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Restaurer
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-16 text-center text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="font-medium">Aucun étudiant archivé.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
