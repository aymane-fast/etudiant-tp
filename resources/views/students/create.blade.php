@extends('layouts.app')

@section('title', 'Nouvel Étudiant')
@section('header', 'Nouvel Étudiant')
@section('subheader', 'Remplissez le formulaire pour inscrire un étudiant')

@section('actions')
    <a href="{{ route('students.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 text-sm font-medium rounded-xl shadow-sm">
        ← Retour
    </a>
@endsection

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">

        @if ($errors->any())
        <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4">
            <h4 class="text-sm font-semibold text-red-700 mb-2">Veuillez corriger les erreurs :</h4>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                <li class="text-sm text-red-600">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('students.store') }}" method="POST" class="space-y-5">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom <span class="text-red-500">*</span></label>
                    <input type="text" name="nom" value="{{ old('nom') }}" required
                           class="w-full px-3 py-2.5 text-sm border @error('nom') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('nom')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Prénom <span class="text-red-500">*</span></label>
                    <input type="text" name="prenom" value="{{ old('prenom') }}" required
                           class="w-full px-3 py-2.5 text-sm border @error('prenom') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('prenom')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full px-3 py-2.5 text-sm border @error('email') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Âge <span class="text-red-500">*</span></label>
                    <input type="number" name="age" value="{{ old('age') }}" required min="16" max="60"
                           class="w-full px-3 py-2.5 text-sm border @error('age') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    @error('age')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mot de passe <span class="text-red-500">*</span></label>
                <input type="text" name="password" value="{{ old('password') }}" required
                       placeholder="Le mot de passe sera communiqué à l'étudiant"
                       class="w-full px-3 py-2.5 text-sm border @error('password') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <p class="mt-1 text-xs text-slate-500">Le mot de passe sera affiché après la création pour être communiqué à l'étudiant</p>
                @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Classe <span class="text-red-500">*</span></label>
                <select name="classe_id"
                        class="w-full px-3 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300 bg-white">
                    @foreach($classes as $classe)
                    <option value="{{ $classe->id }}" {{ old('classe_id') == $classe->id ? 'selected' : '' }}>{{ $classe->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">Matières & Notes</label>
                <div class="space-y-2.5">
                    @foreach($matieres as $matiere)
                    <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <input type="checkbox" name="matiere_id[]" value="{{ $matiere->id }}"
                               id="matiere_{{ $matiere->id }}"
                               class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-400">
                        <label for="matiere_{{ $matiere->id }}" class="flex-1 text-sm font-medium text-slate-700">
                            {{ $matiere->nom }}
                            <span class="text-xs text-slate-400">(Coef. {{ $matiere->coefficient }})</span>
                        </label>
                        <input type="number" name="note[{{ $matiere->id }}]" placeholder="0–20"
                               step="0.01" min="0" max="20"
                               class="w-24 px-2.5 py-1.5 text-sm border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-300">
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('students.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 border border-slate-200 rounded-xl hover:bg-slate-50">
                    Annuler
                </a>
                <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl shadow-sm">
                    Créer l'étudiant
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
