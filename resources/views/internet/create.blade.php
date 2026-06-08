@extends('layout.layout')
@section('content')
<div class="container-fluid">
    <div class="page-header">
        <h3 class="page-title text-success">Ajouter internet à un établissement</h3>
    </div>
    <div class="card">
        <div class="card-body custom-edit-service">
            <form action="{{route('internet.store')}}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="etablissement_id" class="form-label">entre le code gresa d'établissement :</label>
                    <input type="text" name="etablissement_id" id="etablissement_id" class="form-control @error('etablissement_id') is-invalid @enderror" value="{{old('etablissement_id')}}">
                    @error('etablissement_id')
                        <div class="alert alert-danger" role="alert" id="Nom">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="id" class="form-label">entre l'Id d'internet :</label>
                    <input type="text" name="id" id="id" class="form-control @error('id') is-invalid @enderror" value="{{old('id')}}">
                    @error('id')
                        <div class="alert alert-danger" role="alert" id="input_id">>{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="type" class="form-label">entre le Type d'internet :</label>
                    <input type="text" name="type" id="type" class="form-control @error('type') is-invalid @enderror" value="{{old('type')}}">
                    @error('type')
                        <div class="alert alert-danger" role="alert">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="operateur" class="form-label">entre l'opérateur d'internet  :</label>
                    <input type="text" name="operateur" id="operateur" class="form-control @error('operateur') is-invalid @enderror" value="{{old('operateur')}}">
                    @error('operateur')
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
                <div class="col-12 submit-section">
                <button type="submit" class="btn btn-primary submit-btn">Ajouter</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection