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
            <h3 class="page-title text-success">Liste des Etablissements</h3>
        </div>
        <div class="card">
            <div class="card-body custom-edit-service">
                <div class="row">
                    <div class="col-md-6">
                        <a href="{{route('etablissement.create')}}">Ajouter Etablissement <i class="fa-solid fa-school"></i></a>
                    </div>
                    <div class="col-md-6">
                        <form action="{{route('etablissement.index')}}" method="GET">
                            <label id="Search" style="margin-left: 58%;">
                                Recherche par ID Ou Nom:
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
                            <th scope="col">Nom</th>
                            <th scope="col">Commune</th>
                            <th scope="col">Milieu</th>
                            <th scope="col">Cycle</th>
                            <th scope="col">Type</th>
                            <th scope="col">Ref_type</th>
                            <th scope="col" class="nomber">Nombre eleves</th>
                            <th scope="col" class="nomber">Nomber classes</th>
                            <th scope="col">Action</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @if ($etabs->isNotEmpty())
                        @foreach ($etabs as $etab)
                        <tr>
                            <td><a href="{{route('etablissement.show',['etablissement' => $etab->id])}}">{{($etab->id)}}</a></td>
                            <td>{{$etab->nom}}</td>
                            <td>{{$etab->commune}}</td>
                            <td>{{$etab->milieu}}</td>
                            <td>{{$etab->cycle}}</td>
                            <td>{{$etab->type}}</td>
                            <td>{{$etab->ref_type}}</td>
                            <td>{{$etab->nb_eleves}}</td>
                            <td>{{$etab->nb_classes}}</td>
                            <td>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editModal" onclick="EtabEditModal('{{ $etab->id }}', '{{ $etab->nom }}', '{{ $etab->commune }}','{{ $etab->milieu }}','{{ $etab->cycle }}','{{ $etab->type }}','{{ $etab->ref_type }}', '{{ $etab->nb_eleves }}', '{{ $etab->nb_classes}}')">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#DeleteModal" onclick="DeleteModal('{{ $etab->id }}')">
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
                    {{$etabs->links()}}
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
                                <form action="{{ route('import.etablissements') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="file" class="form-label">Sélectionner un fichier à importer Sous la forme (<span class="text text-success">gresa , Nom , Commune , Milieu , Cycle , Type , Ref_type , nb_eleves , nb_classes </span>) : </label>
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
                                <a class="btn btn-danger" href="{{ route('etablissement-export') }}" style="margin-top: 10px;">Export data</a>
                            </div>
                        </div>
                    </div>
                </div>
                        <!-- /Export And Emport Etablissement -->

                    @if ($etabs)
                            <!-- Edit-Modal -->
                    <div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Modifier Une Etablissement</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <form action="{{route('etablissement.update')}}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div style="display: none">
                                        <label for="gressa" class="form-label">entre le code Gresa :</label>
                                        <input type="text" name="gresa" id="gressa" class="form-control" >
                                    </div>
                                    <label for="nom" class="form-label">entre le nom d'etablissement :</label>
                                    <input type="text" name="nom" id="nom" class="form-control" >
                                    <label for="commune" class="form-label">entre le commune :</label>
                                    <input type="text" name="commune" id="commune" class="form-control" >
                                    <label for="milieu" class="form-label">entre le milieu :</label>
                                    <input type="text" name="milieu" id="milieu" class="form-control">
                                    <label for="cycle" class="form-label">entre le cycle :</label>
                                    <input type="text" name="cycle" id="cycle" class="form-control" >
                                    <label for="type" class="form-label">entre le type :</label>
                                    <input type="text" name="type" id="type" class="form-control">
                                    <label for="ref_type" class="form-label">entre le ref_type :</label>
                                    <input type="text" name="ref_type" id="ref_type" class="form-control">
                                    <label for="nb_eleves" class="form-label">entre le nb_eleves :</label>
                                    <input type="text" name="nb_eleves" id="nb_eleves" class="form-control">
                                    <label for="nb_classes" class="form-label">entre le nb_classes :</label>
                                    <input type="text" name="nb_classes" id="nb_classes" class="form-control">
                                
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
                            <form action="{{route('etablissement.destroy')}}" method="POST">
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



