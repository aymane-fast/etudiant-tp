@extends('layouts.app')

@section('title', 'Enseignants')
@section('header', 'Enseignants & Matières')
@section('subheader', 'Gérez les enseignants et leurs affectations')

@section('actions')
    <a href="{{ route('teachers.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvel Enseignant
    </a>
@endsection

@section('content')

{{-- Teachers Table --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden mb-8">
    <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
        <h2 class="text-base font-semibold text-slate-800">Liste des Enseignants</h2>
        <span class="text-xs text-slate-400">{{ $teachers->count() }} enseignant(s)</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-5 py-3">#</th>
                    <th class="px-5 py-3">Nom</th>
                    <th class="px-5 py-3">Email</th>
                    <th class="px-5 py-3">Spécialité</th>
                    <th class="px-5 py-3">Matières</th>
                    <th class="px-5 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse ($teachers as $teacher)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3.5 text-slate-400 font-mono text-xs">{{ $teacher->id }}</td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 bg-emerald-100 text-emerald-700 rounded-full flex items-center justify-center text-sm font-bold flex-shrink-0">
                                {{ strtoupper(substr($teacher->name,0,1)) }}
                            </div>
                            <span class="font-semibold text-slate-800">{{ $teacher->name }}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 text-slate-500">{{ $teacher->email }}</td>
                    <td class="px-5 py-3.5">
                        <span class="inline-block px-2 py-0.5 bg-violet-50 text-violet-700 text-xs font-medium rounded-full">
                            {{ $teacher->speciality }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex flex-wrap gap-1">
                            @forelse($teacher->matieres as $matiere)
                            <span class="inline-block px-2 py-0.5 bg-sky-50 text-sky-700 text-xs font-medium rounded-full">
                                {{ $matiere->nom }}
                            </span>
                            @empty
                            <span class="text-slate-400 text-xs">Aucune</span>
                            @endforelse
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('teachers.show', $teacher->id) }}"
                               class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg">
                                Voir
                            </a>
                            <a href="{{ route('teachers.edit', $teacher->id) }}"
                               class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg">
                                Éditer
                            </a>
                            <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cet enseignant ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-red-50 hover:bg-red-100 text-red-700 rounded-lg">
                                    Suppr.
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center text-slate-400">
                        <p class="font-medium">Aucun enseignant enregistré.</p>
                        <a href="{{ route('teachers.create') }}" class="mt-2 inline-block text-indigo-600 text-sm hover:underline">Ajouter un enseignant</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Matières Overview --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100">
        <h2 class="text-base font-semibold text-slate-800">Aperçu des Matières</h2>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-5 py-3">Matière</th>
                    <th class="px-5 py-3">Coef.</th>
                    <th class="px-5 py-3">Enseignants</th>
                    <th class="px-5 py-3 text-right">Étudiants</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse ($matieres as $matiere)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-5 py-3.5 font-semibold text-slate-700">{{ $matiere->nom }}</td>
                    <td class="px-5 py-3.5">
                        <span class="inline-block w-7 h-7 bg-amber-100 text-amber-700 text-xs font-bold rounded-lg flex items-center justify-center">
                            {{ $matiere->coefficient }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5">
                        @forelse($matiere->teachers as $t)
                        <span class="inline-block mr-1 mb-0.5 px-2 py-0.5 bg-emerald-50 text-emerald-700 text-xs font-medium rounded-full">
                            {{ $t->name }}
                        </span>
                        @empty
                        <span class="text-slate-400 text-xs">Non assigné</span>
                        @endforelse
                    </td>
                    <td class="px-5 py-3.5 text-right">
                        <span class="font-bold text-slate-700">{{ $matiere->students_count }}</span>
                        <span class="text-xs text-slate-400"> étudiants</span>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="px-6 py-10 text-center text-slate-400">Aucune matière.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
