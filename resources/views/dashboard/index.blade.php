@extends('layouts.app')

@section('title', 'Dashboard')
@section('header', 'Tableau de Bord')
@section('subheader', 'Vue d\'ensemble de l\'établissement')

@section('content')

{{-- ─── Stats Cards ─── --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

    @php
        $stats = [
            ['label' => 'Étudiants',   'value' => $totalStudents,  'color' => 'indigo',   'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',  'route' => 'students.index'],
            ['label' => 'Classes',     'value' => $totalClasses,   'color' => 'violet',   'icon' => 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-2 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4', 'route' => 'students.index'],
            ['label' => 'Matières',    'value' => $totalMatieres,  'color' => 'sky',      'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'route' => 'teachers.index'],
            ['label' => 'Enseignants', 'value' => $totalTeachers,  'color' => 'emerald',  'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'route' => 'teachers.index'],
        ];
        $colorMap = [
            'indigo'  => ['bg' => 'bg-indigo-50',  'icon' => 'bg-indigo-100 text-indigo-600',  'text' => 'text-indigo-700',  'border' => 'border-indigo-100'],
            'violet'  => ['bg' => 'bg-violet-50',  'icon' => 'bg-violet-100 text-violet-600',  'text' => 'text-violet-700',  'border' => 'border-violet-100'],
            'sky'     => ['bg' => 'bg-sky-50',     'icon' => 'bg-sky-100 text-sky-600',        'text' => 'text-sky-700',     'border' => 'border-sky-100'],
            'emerald' => ['bg' => 'bg-emerald-50', 'icon' => 'bg-emerald-100 text-emerald-600','text' => 'text-emerald-700', 'border' => 'border-emerald-100'],
        ];
    @endphp

    @foreach ($stats as $stat)
    @php $c = $colorMap[$stat['color']]; @endphp
    <a href="{{ route($stat['route']) }}"
       class="group bg-white rounded-2xl border {{ $c['border'] }} p-6 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5">
        <div class="flex items-center justify-between mb-4">
            <div class="{{ $c['icon'] }} rounded-xl p-3">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/>
                </svg>
            </div>
            <span class="text-xs font-semibold {{ $c['text'] }} {{ $c['bg'] }} px-2.5 py-1 rounded-full">Total</span>
        </div>
        <p class="text-3xl font-bold text-slate-900">{{ $stat['value'] }}</p>
        <p class="text-sm text-slate-500 mt-1">{{ $stat['label'] }}</p>
    </a>
    @endforeach
</div>

{{-- ─── Best Class Card + Quick Actions ─── --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Best Class --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h2 class="text-lg font-semibold text-slate-800 mb-4 flex items-center gap-2">
            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
            </svg>
            Meilleure Classe
        </h2>
        @if($bestClassName)
        <div class="flex items-center gap-5 bg-gradient-to-br from-amber-50 to-orange-50 rounded-xl p-5 border border-amber-100">
            <div class="bg-amber-100 text-amber-700 rounded-full w-14 h-14 flex items-center justify-center text-2xl font-bold flex-shrink-0">🏆</div>
            <div>
                <p class="text-xl font-bold text-slate-900">{{ $bestClassName }}</p>
                <p class="text-sm text-slate-500 mt-1">Moyenne générale de la promo</p>
                <span class="inline-block mt-2 text-lg font-bold text-amber-600">{{ $bestClassAverage }} / 20</span>
            </div>
        </div>
        @else
        <div class="text-center py-10 text-slate-400">
            <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <p class="text-sm">Aucune donnée de classe disponible.</p>
        </div>
        @endif
    </div>

    {{-- Quick Actions --}}
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-6">
        <h2 class="text-lg font-semibold text-slate-800 mb-4">Accès Rapide</h2>
        <div class="flex flex-col gap-2">
            <a href="{{ route('students.create') }}"
               class="flex items-center gap-3 px-4 py-3 bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ajouter un Étudiant
            </a>
            <a href="{{ route('teachers.create') }}"
               class="flex items-center gap-3 px-4 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Ajouter un Enseignant
            </a>
            <a href="{{ route('students.classement') }}"
               class="flex items-center gap-3 px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Voir le Classement
            </a>
            <a href="{{ route('students.showDeleted') }}"
               class="flex items-center gap-3 px-4 py-3 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-sm font-medium">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                Étudiants Archivés
            </a>
        </div>
    </div>
</div>

@endsection
