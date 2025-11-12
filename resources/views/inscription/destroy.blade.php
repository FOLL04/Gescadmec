@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Confirmer la suppression</div>

                <div class="card-body">
                    <p>Êtes-vous sûr de vouloir supprimer cette inscription ?</p>
                    
                    <form action="{{ route('inscriptions.destroy', $inscription->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        
                        <button type="submit" class="btn btn-danger">
                            Supprimer
                        </button>
                        <a href="{{ route('inscriptions.index') }}" class="btn btn-secondary">
                            Annuler
                        </a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection