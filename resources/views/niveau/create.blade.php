@extends('layouts.app') 

@section('content')
<div class="pl-64 max-w-3xl mx-auto p-6 sm:p-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Créer un Nouveau Niveau de Cours</h1>

    {{-- Affichage des erreurs --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <strong class="font-bold">Erreur de validation :</strong>
            <ul class="mt-2 list-disc list-inside text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Formulaire --}}
    <form action="{{ route('niveaux.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-6 space-y-5">
        @csrf

        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom du Niveau</label>
            <input 
                type="text" 
                name="nom" 
                id="nom" 
                value="{{ old('nom') }}" 
                required
                placeholder="Ex: Débutant A1"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            >
        </div>

        <div>
            <label for="code" class="block text-sm font-medium text-gray-700">Code</label>
            <input 
                type="text" 
                name="code" 
                id="code" 
                value="{{ old('code') }}" 
                required
                placeholder="Ex: A1"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            >
        </div>

        <div>
            <label for="duree_standards_mois" class="block text-sm font-medium text-gray-700">Durée standard (mois)</label>
            <input 
                type="number" 
                name="duree_standards_mois" 
                id="duree_standards_mois" 
                value="{{ old('duree_standards_mois') }}" 
                placeholder="Durée en mois"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            >
        </div>

        <div>
            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
            <textarea 
                name="description" 
                id="description" 
                rows="4"
                placeholder="Description détaillée du niveau"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500"
            >{{ old('description') }}</textarea>
        </div>

        <div class="flex items-center justify-between pt-4">
            <button 
                type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-4 rounded shadow transition duration-150"
            >
                Enregistrer
            </button>
            <a href="{{ route('niveaux.index') }}" class="text-indigo-600 hover:underline text-sm font-medium">
                Annuler
            </a>
        </div>
    </form>
</div>
@endsection
