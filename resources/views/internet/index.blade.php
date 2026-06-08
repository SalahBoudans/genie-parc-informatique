@extends('layout.layout')
@section('content')
    <div class="container-fluid">
        @if(session('success'))
            <div class="container alert alert-success" role="alert">
                {{ session('success') }}
            </div>
        @endif

                                    <!-- Page Header -->

        <div class="page-header">
            <h3 class="page-title text-success">une liste  </h3>
        </div>
        <div class="card">
            <div class="card-body custom-edit-service">
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('internet.create')}}">Ajouter internet à un établissement  <i class="fa fa-wifi"></i></a>
                    </div>
                    <div class="col-md-6">
                        <form action="{{route('internet.index')}}" method="GET">
                            <label id="Search" style="margin-left: 62%;">
                                Recherche par nom ou type :
                                <input type="search" name="search" class="form-control form-control-sm" placeholder="" aria-controls="product-table" >
                            </label>
                        </form>
                    </div>
                </div>

                                    <!-- End Page Header -->

                <table class="table table-hover table-striped">
                    <thead>
                        <tr>
                            <th scope="col">gresa</th>
                            <th scope="col">Nom D'etablissement</th>
                            {{-- <th scope="col">Id Internet</th> --}}
                            <th scope="col">Type</th>
                            <th scope="col">Etat</th>
                            <th scope="col" >operateur</th>
                            <th scope="col">Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @if ($internets->isNotEmpty())
                        @foreach ($internets as $internet)
                        <tr>
                            <td><a href="{{route('etablissement.show',['etablissement' => $internet->etablissement_id])}}">{{$internet->etablissement_id}}</a></td>
                            <td>{{$internet->nom}}</td>
                            {{-- <td>{{($internet->id)}}</td> --}}
                            <td>{{$internet->type}}</td>
                            <td>{{$internet->etat}}</td>
                            <td>{{$internet->operateur}}</td>
                            
                            <td>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="InternetEditModal('{{ $internet->id }}', '{{ $internet->etablissement_id }}', '{{ $internet->type }}','{{ $internet->etat }}','{{ $internet->operateur }}')">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#DeleteModal" onclick="DeleteModal('{{ $internet->id }}')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                        @else
                            <tr>
                                <td colspan="4">Aucun internet trouvé</td>
                            </tr>
                        @endif
                    </tbody>
                </table>
                <div class="d-flex justify-content-center my-4">
                    {{$internets->links()}}
                </div>
                                <!-- Export And Emport Etablissement -->
                <p>
                    @if (Auth::user()->role == 'admin')
                        <a class="btn btn-primary" data-bs-toggle="collapse" href="#multiCollapseExample1" role="button" aria-expanded="false" aria-controls="multiCollapseExample1">Import les données</a>
                    @endif
                    <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target="#multiCollapseExample2" aria-expanded="false" aria-controls="multiCollapseExample2">Export les données</button>
                    {{-- <button class="btn btn-primary" type="button" data-bs-toggle="collapse" data-bs-target=".multi-collapse" aria-expanded="false" aria-controls="multiCollapseExample1 multiCollapseExample2">Toggle both elements</button> --}}
                </p>
                <div class="row">
                    <div class="col">
                        <div class="collapse multi-collapse" id="multiCollapseExample1">
                            <div class="card card-body">
                                <form action="{{ route('import.internet') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="file" class="form-label">Sélectionner un fichier à importer Sous la forme (<span class="text text-success">id , type_internet , etat_internet , operateur_internet , gresa </span> ) :</label>
                                        <input class="form-control" name="file" accept=".xlsx, .xls" type="file" id="file" multiple>
                                        <button class="btn btn-danger" type="submit" style="margin-top: 10px;">Import Data</button>
                                        <p class="text text-danger" style="margin-top: 15px;"><span style="font-weight: 700;">Note Bien</span> : Le nom de la colonne doit etre dans cette liste ci-dessus</p>
                                    </div>
                                </form>                        
                            </div>
                        </div>
                    </div>
                    <div class="col">
                        <div class="collapse multi-collapse" id="multiCollapseExample2">
                            <div class="card card-body" style="padding-bottom: 82px;">
                                <label >Cliquez ici pour Exporter les données :</label>
                                <a class="btn btn-danger" href="{{ route('export.internet') }}" style="margin-top: 10px;">Export data</a>
                            </div>
                        </div>
                    </div>
                </div>
                        <!-- /Export And Emport Etablissement -->
                        
                    @if ($internets)
                                <!-- Edit-Modal -->
                    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modifier Une Etablissement</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{route('internet.update')}}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div style="display: none">
                                        <label for="id" class="form-label">entre id de internet :</label>
                                        <input type="text" name="id" id="id" class="form-control" >
                                    </div>
                                    <label for="gresa" class="form-label">entre le code Gresa :</label>
                                    <input type="text" name="gresa" id="gresa" class="form-control" disabled>
                                    <label for="type" class="form-label">entre le type :</label>
                                    <input type="text" name="type" id="type" class="form-control" >
                                    <label for="etat" class="form-label">entre l'état :</label>
                                    <input type="text" name="etat" id="etat" class="form-control">
                                    <label for="operateur" class="form-label">entre le operateur :</label>
                                    <input type="text" name="operateur" id="operateur" class="form-control" >
                            </div>
                            <div class="modal-footer">
                                <input type="submit" class="btn btn-primary" value="Sauvegarder les modifications">
                                </form>
                            </div>
                        </div>
                        </div>
                    </div>
                                <!--END Edite-Modal -->

                                <!-- Delete-Modal -->
                    <div class="modal fade" id="DeleteModal" aria-hidden="true" aria-labelledby="exampleModalToggleLabel" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="Delete-modal">
                                <i class="fa fa-triangle-exclamation"></i>
                            </div>
                            <h2 class="h2-model">Vous etes sure?</h2>
                            <p class="p-model">vous ne pourrez pas revenir en arrière</p>
                            <form action="{{route('internet.destroy')}}" method="POST">
                                @csrf
                                @method('DELETE')
                                <div class="button_t">
                                <input type="text" name="id" id="idDel" style="display: none">
                                <button class="btn btn-success" type="submit"><i class="fa-solid fa-trash-can"></i> Suprimer!</button> 
                                <button type="button" class="btn btn-danger" data-bs-dismiss="modal"><i class="fa-solid fa-xmark"></i> Annuler!</button>
                                </div>
                            </form>
                        </div>
                        </div>
                    </div>
                                <!-- END Delete-Modal -->
                    @endif 
            </div>
        </div>
    </div>
@endsection



