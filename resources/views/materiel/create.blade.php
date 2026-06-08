@extends('layout.layout')
@section('content')
<div class="container-fluid">
    <div class="page-header">
        <h3 class="page-title text-success">Ajouter un Matériel</h3>
    </div>
    <div class="card">
        <div class="card-body custom-edit-service">
            <form action="{{route('materiel.store')}}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="etablissement_id" class="form-label">entre le code gresa d'établissement :</label>
                    <input type="text" name="etablissement_id" id="etablissement_id" class="form-control @error('etablissement_id') is-invalid @enderror" value="{{old('etablissement_id')}}">
                    @error('etablissement_id')
                        <div class="alert alert-danger" role="alert" id="Nom">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="id" class="form-label">entre l'Id de Matériel :</label>
                    <input type="text" name="id" id="id" class="form-control @error('id') is-invalid @enderror" value="{{old('id')}}">
                    @error('id')
                        <div class="alert alert-danger" role="alert" id="input_id">>{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="type" class="form-label">entre le Type de Matériel :</label>
                    <input type="text" name="type" id="type" class="form-control @error('type') is-invalid @enderror" value="{{old('type')}}">
                    @error('type')
                        <div class="alert alert-danger" role="alert">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="description" class="form-label">entre la description de Matériel :</label>
                    <input type="text" name="description" id="description" class="form-control @error('description') is-invalid @enderror" value="{{old('description')}}">
                    @error('description')
                        <div class="alert alert-danger" role="alert" id="ref">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="etat" class="form-label">entre l'état :</label>
                    <select id="etat" name="etat" class="form-select">
                        <option selected>جيد</option>
                        <option value="متوسط">متوسط</option>
                        <option value="ضعيف">ضعيف</option>
                    </select>
                </div>
                
                <div class="col-md-4">
                    <label for="date_reception" class="form-label">choisir une date de réception :</label>
                    <input type="date" name="date_reception" id="date_reception" class="form-control @error('date_reception') is-invalid @enderror" value="{{old('date_reception')}}">
                    @error('date_reception')
                        <div class="alert alert-danger" role="alert" id="class">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-12 submit-section">
                <button type="submit" class="btn btn-primary submit-btn">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection