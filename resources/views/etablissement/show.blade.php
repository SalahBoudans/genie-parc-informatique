@extends('layout.layout')
@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-xl-10 col-sm-10 m-auto col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title text-center text-info">Etablissement</h4>
                    </div>
                    <div class="card-body custom-edit-service">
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
                                </tr>
                            </thead>
                            <tbody>
                                <td>{{($etab->id)}}</td>
                                <td>{{$etab->nom}}</td>
                                <td>{{$etab->commune}}</td>
                                <td>{{$etab->milieu}}</td>
                                <td>{{$etab->cycle}}</td>
                                <td>{{$etab->type}}</td>
                                <td>{{$etab->ref_type}}</td>
                                <td>{{$etab->nb_eleves}}</td>
                                <td>{{$etab->nb_classes}}</td>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-xl-10 col-sm-10 m-auto col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title text-center text-info">Materiels</h4>
                    </div>
                    <div class="card-body custom-edit-service">
                        @if ($materiels->isEmpty())
                        <h4 class="text-danger text-center text-warning" dir="auto">Cette institution ne dispose pas de matériel d'information</h4>
                        @else
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Gresa</th>
                                        <th scope="col">Id Materiel</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Etat</th>
                                        <th scope="col" >Description</th>
                                        <th scope="col">Date Reception</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($materiels as $materiel)
                                    <tr>
                                        <td>{{$materiel->etablissement_id}}</td>
                                        <td>{{($materiel->id)}}</td>
                                        <td>{{$materiel->type}}</td>
                                        <td>{{$materiel->etat}}</td>
                                        <td>{{$materiel->description}}</td>
                                        <td>{{$materiel->date_reception}}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-xl-10 col-sm-10 m-auto col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title text-center text-info">Internet</h4>
                    </div>
                    <div class="card-body custom-edit-service">
                        @if ($internet)
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th scope="col">Id Internet</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Etat</th>
                                        <th scope="col" >operateur</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>{{($internet->id)}}</td>
                                        <td>{{$internet->type}}</td>
                                        <td>{{$internet->etat}}</td>
                                        <td>{{$internet->operateur}}</td>
                                    </tr>
                                </tbody>
                            </table>
                        @else
                            <h4 class="text-danger text-center text-warning" dir="auto">Cette institution ne dispose pas d'internet</h4>
                        @endif
                </div>
            </div>
        </div>
    </div>
@endsection
