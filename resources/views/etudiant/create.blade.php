@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 sm:p-6 lg:p-8">
    <h1 class="text-3xl font-bold mb-6 text-gray-800">Créer un Nouvel Étudiant</h1>

    {{-- Affichage des erreurs de validation --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('etudiants.store') }}" class="bg-white p-6 rounded-lg shadow-md space-y-6">
        @csrf

        {{-- NOM --}}
        <div>
            <label for="nom" class="block text-gray-700 font-semibold mb-2">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- PRÉNOM --}}
        <div>
            <label for="prenom" class="block text-gray-700 font-semibold mb-2">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- DATE DE NAISSANCE --}}
        <div>
            <label for="date_naissance" class="block text-gray-700 font-semibold mb-2">Date de Naissance</label>
            <input type="date" id="date_naissance" name="date_naissance" value="{{ old('date_naissance') }}" required
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- TÉLÉPHONE --}}
        <div>
            <label for="telephone" class="block text-gray-700 font-semibold mb-2">Téléphone</label>
            <input type="text" id="telephone" name="telephone" value="{{ old('telephone') }}" required
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- EMAIL --}}
        <div>
            <label for="email" class="block text-gray-700 font-semibold mb-2">Email (Optionnel)</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- ADRESSE --}}
        <div>
            <label for="adresse" class="block text-gray-700 font-semibold mb-2">Adresse (Optionnel)</label>
            <textarea id="adresse" name="adresse" rows="2"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('adresse') }}</textarea>
        </div>

        {{-- MOTIVATION --}}
        <div>
            <label for="motivation" class="block text-gray-700 font-semibold mb-2">Motivation (Optionnel)</label>
            <textarea id="motivation" name="motivation" rows="2"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">{{ old('motivation') }}</textarea>
        </div>

        {{-- CONTACT URGENCE --}}
        <div>
            <label for="nom_contact_urgence" class="block text-gray-700 font-semibold mb-2">Nom Contact d'Urgence</label>
            <input type="text" id="contact_urgence" name="nom_contact_urgence" value="{{ old('nom_contact_urgence') }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        {{-- TÉLÉPHONE URGENCE --}}
        <div>
            <label for="telephone_contact_urgente" class="block text-gray-700 font-semibold mb-2">Téléphone d'Urgence</label>
            <input type="text" id="telephone_urgence" name="telephone_contact_urgente" value="{{ old('telephone_contact_urgente') }}"
                class="w-full border-gray-300 rounded-lg shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
        </div>

        <div class="flex justify-end">
            <button type="submit"
                class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-lg shadow-md transition duration-150 ease-in-out">
                Enregistrer l'Étudiant
            </button>
        </div>
    </form>
</div>
@endsection

<style>
    input[type="email"],
input[type="password"] {
    width: 100%;
    padding: 8px;
    border: 1px solid #ddd;
    border-radius: 4px;
    transition: border-color 0.3s ease;
}

input[type="email"]:focus,
input[type="password"]:focus {
    border-color: #4CAF50;
    outline: none;
}
button {
    width: 100%;
    padding: 10px;
    background: #4CAF50;
    color: blue;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

button:hover {
    background-color: #45a049;
}
</style>