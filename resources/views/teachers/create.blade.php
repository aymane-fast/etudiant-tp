@extends('layouts.app')

@section('title', 'Nouvel Enseignant')
@section('header', 'Nouvel Enseignant')
@section('subheader', 'Enregistrez un nouvel enseignant et ses matières')

@section('actions')
    <a href="{{ route('teachers.index') }}"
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

        <form action="{{ route('teachers.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Nom complet <span class="text-red-500">*</span></label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full px-3 py-2.5 text-sm border @error('name') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                @error('name')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Email <span class="text-red-500">*</span></label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full px-3 py-2.5 text-sm border @error('email') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                @error('email')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Mot de passe <span class="text-red-500">*</span></label>
                <input type="text" name="password" value="{{ old('password') }}" required
                       placeholder="Le mot de passe sera communiqué à l'enseignant"
                       class="w-full px-3 py-2.5 text-sm border @error('password') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                <p class="mt-1 text-xs text-slate-500">Le mot de passe sera affiché après la création pour être communiqué à l'enseignant</p>
                @error('password')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">Spécialité <span class="text-red-500">*</span></label>
                <input type="text" name="speciality" value="{{ old('speciality') }}" required
                       class="w-full px-3 py-2.5 text-sm border @error('speciality') border-red-400 @else border-slate-200 @enderror rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-300">
                @error('speciality')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-3">Matières enseignées</label>
                @error('matiere_id')<p class="mb-2 text-xs text-red-500">{{ $message }}</p>@enderror
                <div class="space-y-2.5">
                    @foreach($matieres as $matiere)
                    <div class="flex items-center gap-4 p-3 bg-slate-50 rounded-xl border border-slate-100">
                        <input type="checkbox" name="matiere_id[]" value="{{ $matiere->id }}"
                               id="m_{{ $matiere->id }}"
                               class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-400">
                        <label for="m_{{ $matiere->id }}" class="text-sm font-medium text-slate-700">
                            {{ $matiere->nom }}
                            <span class="text-xs text-slate-400">(Coef. {{ $matiere->coefficient }})</span>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                <a href="{{ route('teachers.index') }}"
                   class="px-5 py-2.5 text-sm font-medium text-slate-600 hover:text-slate-800 border border-slate-200 rounded-xl hover:bg-slate-50">
                    Annuler
                </a>
                <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white rounded-xl shadow-sm">
                    Créer l'enseignant
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
