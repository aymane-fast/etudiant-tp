@extends('layouts.app')

@section('title', 'Classement')
@section('header', 'Classement Général')
@section('subheader', 'Palmarès des étudiants classés par moyenne')

@section('actions')
    <a href="{{ route('students.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-xl shadow-sm">
        ← Liste des étudiants
    </a>
@endsection

@section('content')
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-5 py-3 w-16">Rang</th>
                    <th class="px-5 py-3">Nom</th>
                    <th class="px-5 py-3">Prénom</th>
                    <th class="px-5 py-3">Classe</th>
                    <th class="px-5 py-3 text-right">Moyenne</th>
                    <th class="px-5 py-3 text-center">Statut</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse ($students as $index => $student)
                @php
                    $isFirst  = $index === 0;
                    $isSecond = $index === 1;
                    $isThird  = $index === 2;
                    $admitted = $student->average >= 10;
                @endphp
                <tr class="hover:bg-slate-50 transition-colors {{ $isFirst ? 'bg-amber-50/50' : '' }}">
                    <td class="px-5 py-4">
                        @if($isFirst)
                            <span class="inline-flex items-center justify-center w-8 h-8 bg-amber-400 text-white text-sm font-bold rounded-full shadow-sm">🦹</span>
                        @elseif($isSecond)
                            <span class="inline-flex items-center justify-center w-8 h-8 bg-slate-400 text-white text-sm font-bold rounded-full">2</span>
                        @elseif($isThird)
                            <span class="inline-flex items-center justify-center w-8 h-8 bg-amber-700 text-white text-sm font-bold rounded-full">3</span>
                        @else
                            <span class="text-slate-400 font-medium pl-2">{{ $index + 1 }}</span>
                        @endif
                    </td>
                    <td class="px-5 py-4 font-semibold {{ $isFirst ? 'text-amber-800' : 'text-slate-800' }}">{{ $student->nom }}</td>
                    <td class="px-5 py-4 text-slate-600">{{ $student->prenom }}</td>
                    <td class="px-5 py-4">
                        <span class="inline-block px-2 py-0.5 bg-indigo-50 text-indigo-700 text-xs font-medium rounded-full">
                            {{ $student->classe->nom }}
                        </span>
                    </td>
                    <td class="px-5 py-4 text-right">
                        <span class="text-lg font-bold {{ $admitted ? 'text-emerald-600' : 'text-red-500' }}">
                            {{ number_format($student->average, 2) }}
                        </span>
                        <span class="text-xs text-slate-400">/20</span>
                    </td>
                    <td class="px-5 py-4 text-center">
                        <div class="flex flex-col items-center gap-1">
                            @if($admitted)
                            <span class="px-2.5 py-0.5 bg-emerald-100 text-emerald-700 text-xs font-semibold rounded-full">✓ Admis</span>
                            @else
                            <span class="px-2.5 py-0.5 bg-red-100 text-red-700 text-xs font-semibold rounded-full">✗ Ajourné</span>
                            @endif
                            @if($isFirst)
                            <span class="px-2 py-0.5 bg-amber-100 text-amber-700 text-xs font-bold rounded-full">🏆 Major</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                        <p class="font-medium">Aucun étudiant avec des notes disponibles.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
