@extends('layouts.app')

@section('title', 'Étudiants')
@section('header', 'Liste des Étudiants')
@section('subheader', 'Gérez l\'ensemble des étudiants inscrits')

@section('actions')
    <a href="{{ route('students.create') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-xl shadow-sm">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
        </svg>
        Nouvel Étudiant
    </a>
@endsection

@section('content')

{{-- ─── Filters ─── --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-5 mb-6">
    <form action="{{ route('students.index') }}" method="GET" class="flex flex-wrap gap-3 items-end">
        <div class="flex-1 min-w-[180px]">
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Rechercher</label>
            <div class="relative">
                <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Nom ou prénom..."
                       class="w-full pl-9 pr-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-300">
            </div>
        </div>
        <div class="min-w-[160px]">
            <label class="block text-xs font-semibold text-slate-500 mb-1.5 uppercase tracking-wide">Classe</label>
            <select name="class_id"
                    class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-300 bg-white">
                <option value="">Toutes les classes</option>
                @foreach ($classes as $classe)
                    <option value="{{ $classe->id }}" {{ request('class_id') == $classe->id ? 'selected' : '' }}>
                        {{ $classe->nom }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="flex items-center gap-2 pb-0.5">
            <input type="checkbox" id="admitted" name="admitted" value="1"
                   {{ request('admitted') == 1 ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-400">
            <label for="admitted" class="text-sm text-slate-600 font-medium">Admis seulement</label>
        </div>
        <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-900 text-white text-sm font-medium rounded-lg">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 010 2H4a1 1 0 01-1-1zm3 6a1 1 0 011-1h10a1 1 0 010 2H7a1 1 0 01-1-1zm4 6a1 1 0 011-1h2a1 1 0 010 2h-2a1 1 0 01-1-1z"/>
            </svg>
            Filtrer
        </button>
        @if(request()->hasAny(['search','class_id','admitted','sort']))
        <a href="{{ route('students.index') }}"
           class="inline-flex items-center gap-1.5 px-3 py-2 text-sm text-slate-500 hover:text-slate-700 border border-slate-200 rounded-lg hover:bg-slate-50">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Effacer
        </a>
        @endif
    </form>
</div>

{{-- ─── Stats mini-bar ─── --}}
<div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-6">
    @foreach ($classes as $classe)
    <div class="bg-white rounded-xl border border-slate-100 shadow-sm px-4 py-3 flex items-center justify-between">
        <span class="text-xs font-medium text-slate-500 truncate">{{ $classe->nom }}</span>
        <span class="text-sm font-bold text-indigo-600 ml-2">{{ $classe->students_count }}</span>
    </div>
    @endforeach
</div>

{{-- ─── Table ─── --}}
<div class="bg-white rounded-2xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 border-b border-slate-100 text-xs font-semibold text-slate-500 uppercase tracking-wide">
                <tr>
                    <th class="px-4 py-3">
                        <a href="{{ route('students.index', array_merge(request()->all(), ['sort' => 'id'])) }}"
                           class="flex items-center gap-1 hover:text-slate-800">#</a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ route('students.index', array_merge(request()->all(), ['sort' => 'classe_id'])) }}"
                           class="flex items-center gap-1 hover:text-slate-800">Classe</a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ route('students.index', array_merge(request()->all(), ['sort' => 'nom'])) }}"
                           class="flex items-center gap-1 hover:text-slate-800">Nom</a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ route('students.index', array_merge(request()->all(), ['sort' => 'prenom'])) }}"
                           class="flex items-center gap-1 hover:text-slate-800">Prénom</a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ route('students.index', array_merge(request()->all(), ['sort' => 'email'])) }}"
                           class="flex items-center gap-1 hover:text-slate-800">Email</a>
                    </th>
                    <th class="px-4 py-3">
                        <a href="{{ route('students.index', array_merge(request()->all(), ['sort' => 'age'])) }}"
                           class="flex items-center gap-1 hover:text-slate-800">Âge</a>
                    </th>
                    <th class="px-4 py-3">Matières</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-50">
                @forelse ($etudiants as $student)
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-4 py-3 text-slate-400 font-mono text-xs">{{ $student->id }}</td>
                    <td class="px-4 py-3">
                        <span class="inline-block px-2 py-0.5 bg-indigo-50 text-indigo-700 text-xs font-medium rounded-full">
                            {{ $student->classe->nom ?? '—' }}
                        </span>
                    </td>
                    <td class="px-4 py-3 font-semibold text-slate-800">{{ $student->nom }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $student->prenom }}</td>
                    <td class="px-4 py-3 text-slate-500">{{ $student->email }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $student->age }} ans</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @foreach($student->matieres as $matiere)
                            @php $note = $matiere->pivot->note; @endphp
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium
                                {{ $note >= 10 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-700' }}">
                                {{ $matiere->nom }}
                                <strong>{{ number_format($note,1) }}</strong>
                            </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center justify-end gap-1.5">
                            <a href="{{ route('students.show', $student->id) }}"
                               class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Voir
                            </a>
                            <a href="{{ route('students.edit', $student->id) }}"
                               class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-indigo-50 hover:bg-indigo-100 text-indigo-700 rounded-lg">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                                Éditer
                            </a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                  onsubmit="return confirm('Supprimer cet étudiant ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-red-50 hover:bg-red-100 text-red-700 rounded-lg">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    Suppr.
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-16 text-center text-slate-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p class="font-medium">Aucun étudiant trouvé.</p>
                        <a href="{{ route('students.create') }}" class="mt-2 inline-block text-indigo-600 text-sm hover:underline">Ajouter un étudiant</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{-- Pagination --}}
    @if($etudiants->hasPages())
    <div class="border-t border-slate-100 px-4 py-3">
        {{ $etudiants->links() }}
    </div>
    @endif
</div>

@endsection
