@extends('layouts.app')

@section('title', 'Dashboard Étudiant')
@section('header', 'Tableau de Bord Étudiant')
@section('subheader', 'Bienvenue {{ $student->prenom }} {{ $student->nom }}')

@section('content')

{{-- ─── Stats Cards ─── --}}
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
    <div class="bg-white rounded-2xl border border-violet-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-violet-100 text-violet-600 rounded-xl p-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ $student->classe->nom ?? 'N/A' }}</p>
        <p class="text-sm text-slate-500 mt-1">Ma Classe</p>
    </div>

    <div class="bg-white rounded-2xl border border-sky-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-sky-100 text-sky-600 rounded-xl p-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ $matieres->count() }}</p>
        <p class="text-sm text-slate-500 mt-1">Matières</p>
    </div>

    <div class="bg-white rounded-2xl border border-emerald-100 p-6 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="bg-emerald-100 text-emerald-600 rounded-xl p-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                </svg>
            </div>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ number_format($average, 2) }}</p>
        <p class="text-sm text-slate-500 mt-1">Moyenne Générale</p>
    </div>
</div>

{{-- ─── My Grades ─── --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
    <h2 class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2">
        <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
        </svg>
        Mes Notes
    </h2>
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="border-b border-slate-100">
                    <th class="text-left py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Matière</th>
                    <th class="text-center py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Coefficient</th>
                    <th class="text-center py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Note</th>
                    <th class="text-center py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Note Pondérée</th>
                    <th class="text-center py-3 px-4 text-xs font-semibold text-slate-600 uppercase tracking-wide">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @foreach($matieres as $matiere)
                @php
                    $note = $matiere->pivot->note;
                    $ponderedNote = $note * $matiere->coefficient;
                    $status = $note >= 10 ? 'success' : 'danger';
                    $statusColors = [
                        'success' => 'bg-emerald-100 text-emerald-700',
                        'danger' => 'bg-red-100 text-red-700'
                    ];
                @endphp
                <tr class="hover:bg-slate-50">
                    <td class="py-3 px-4 text-sm font-medium text-slate-800">{{ $matiere->nom }}</td>
                    <td class="py-3 px-4 text-center">
                        <span class="text-xs bg-indigo-100 text-indigo-700 px-2 py-1 rounded-full font-medium">
                            {{ $matiere->coefficient }}
                        </span>
                    </td>
                    <td class="py-3 px-4 text-center text-sm font-semibold text-slate-800">
                        {{ number_format($note, 2) }} / 20
                    </td>
                    <td class="py-3 px-4 text-center text-sm text-slate-600">
                        {{ number_format($ponderedNote, 2) }}
                    </td>
                    <td class="py-3 px-4 text-center">
                        <span class="text-xs {{ $statusColors[$status] }} px-2 py-1 rounded-full font-medium">
                            {{ $note >= 10 ? 'Admis' : 'Échec' }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="border-t-2 border-slate-200 bg-slate-50">
                    <td class="py-3 px-4 text-sm font-bold text-slate-800" colspan="2">Moyenne Générale</td>
                    <td class="py-3 px-4 text-center text-base font-bold text-indigo-600">
                        {{ number_format($average, 2) }} / 20
                    </td>
                    <td class="py-3 px-4" colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

@endsection
