@extends('layout.layout')
@section('content')
<div class="container-fluid">
    <div class="page-header">
        <h3 class="page-title text-success">Ajouter une Etablissement</h3>
    </div>
    <div class="card">
        <div class="card-body custom-edit-service">
            <form action="{{route('etablissement.store')}}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-6">
                    <label for="id" class="form-label">entre le code Gresa :</label>
                    <input type="text" name="id" id="id" onkeyup="myfunction()" class="form-control @error('id') is-invalid @enderror" value="{{old('id')}}">
                    @error('id')
                        <div class="alert alert-danger" role="alert">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="nom" class="form-label">entre le nom de etablissement :</label>
                    <input type="text" name="nom" id="nom" class="form-control @error('nom') is-invalid @enderror" value="{{old('nom')}}">
                    @error('nom')
                        <div class="alert alert-danger" role="alert" id="Nom">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="commune" class="form-label">entre le commune :</label>
                    <input type="text" name="commune" id="commune" class="form-control @error('commune') is-invalid @enderror" value="{{old('commune')}}">
                    @error('commune')
                        <div class="alert alert-danger" role="alert">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6">
                    <label for="ref_type" class="form-label">entre le ref_type</label>
                    <input type="text" name="ref_type" id="ref_type" class="form-control @error('ref_type') is-invalid @enderror" value="{{old('ref_type')}}">
                    @error('ref_type')
                        <div class="alert alert-danger" role="alert" id="ref">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-4">
                    <label for="milieu" class="form-label">entre le milieu :</label>
                    <select id="milieu" name="milieu" class="form-select">
                        <option selected>حضري</option>
                        <option value="قروي">قروي</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="cycle" class="form-label">entre le cycle :</label>
                    <select id="cycle" name="cycle" class="form-select">
                        <option selected >ابتدائي</option>
                        <option value="تانوي اعدادي">تانوي اعدادي</option>
                        <option value="تانوي تاهيلي">تانوي تاهيلي</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="type" class="form-label">entre le type :</label>
                    <select id="type" name="type" class="form-select">
                        <option selected>مدرسة مستقلة</option>
                        <option value="ملحقة مدرسة مستقلة">ملحقة مدرسة مستقلة</option>
                        <option value="مركزية مجموعة مدارس">مركزية مجموعة مدارس</option>
                        <option value="فرعية">فرعية</option>
                    </select>        
                </div>
                <div class="col-md-4">
                    <label for="nb_eleves" class="form-label">entre le nb_eleves :</label>
                    <input type="text" name="nb_eleves" id="nb_eleves" class="form-control @error('nb_eleves') is-invalid @enderror" value="{{old('nb_eleves')}}">
                    @error('nb_eleves')
                        <div class="alert alert-danger" role="alert">{{ $message }}</div>
                    @enderror       
                </div>
                <div class="col-md-4">
                    <label for="nb_classes" class="form-label" class="form-control">entre le nb_classes :</label>
                    <input type="text" name="nb_classes" id="nb_classes" class="form-control @error('nb_classes') is-invalid @enderror" value="{{old('nb_classes')}}">        
                    @error('nb_classes')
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